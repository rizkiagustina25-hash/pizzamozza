<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\OrderPaymentService;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class PaymentController extends Controller
{
    /**
     * Konfigurasi Midtrans.
     */
    private function configureMidtrans(): void
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;

        Config::$curlOptions = [
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_HTTPHEADER => [
                'Expect:',
            ],
        ];
    }

    /**
     * Menampilkan halaman pembayaran.
     */
    public function index()
    {
        $orderId = session()->get('order_id');

        if (!$orderId) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $order = Order::with([
            'items.product',
            'items.variant'
        ])
            ->where('id', $orderId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $isProduction = (bool) config('services.midtrans.is_production');

        $snapJsUrl = $isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';

        $paymentMethod = session()->get('payment_method') ?: ($order->payment_method ?: 'qris');

        // Snap token hanya dipakai untuk QRIS yang belum dibayar.
        $snapToken = null;
        if ($paymentMethod === 'qris' && $order->payment_status !== 'paid') {
            $snapToken = session()->get('snap_token') ?: $order->snap_token;
        }

        return view('payment.index', [
            'order' => $order,
            'total' => $order->total_price,
            'payment_method' => $paymentMethod,
            'snapJsUrl' => $snapJsUrl,
            'clientKey' => config('services.midtrans.client_key'),
            'snapToken' => $snapToken,
        ]);
    }

    /**
     * Memproses pembayaran.
     */
    public function process(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,cash'],
        ]);

        $paymentMethod = $validated['payment_method'];

        $orderId = session()->get('order_id');
        if (!$orderId) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $order = Order::with(['items.product', 'items.variant'])
            ->where('id', $orderId)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return redirect()->route('payment.success');
        }

        if ($order->status === 'cancelled') {
            return back()->with(
                'error',
                'Pesanan yang dibatalkan tidak dapat dibayar.'
            );
        }

        if ($order->items->isEmpty()) {
            return back()->with(
                'error',
                'Pesanan tidak memiliki item.'
            );
        }

        // Pembayaran tunai.
        if ($paymentMethod === 'cash') {
            if ($order->snap_token) {
                return back()->with(
                    'error',
                    'Transaksi QRIS sudah dibuat. Silakan selesaikan pembayaran QRIS tersebut.'
                );
            }

            $order->update([
                'payment_method' => 'cash',
            ]);

            session()->put('payment_method', 'cash');
            session()->forget('snap_token');

            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with(
                    'success',
                    'Pesanan berhasil dibuat dengan pembayaran tunai. Silakan bayar kepada admin atau karyawan.'
                );
        }

        // Gunakan Snap Token yang sudah tersimpan.
        if ($order->snap_token) {
            $order->update([
                'payment_method' => 'qris',
            ]);

            session()->put('payment_method', 'qris');
            session()->flash('snap_token', $order->snap_token);

            return redirect()->route('payment.index');
        }

        $this->configureMidtrans();

        $itemDetails = [];
        $itemTotal = 0;

        foreach ($order->items as $index => $item) {
            $price = (int) round((float) $item->price);
            $quantity = (int) $item->quantity;

            if ($price < 0 || $quantity < 1) {
                return back()->with(
                    'error',
                    'Data produk dalam pesanan tidak valid.'
                );
            }

            $itemTotal += $price * $quantity;

            $itemDetails[] = [
                'id' => 'PRODUCT-' . $item->product_id . '-' . $index,
                'price' => $price,
                'quantity' => $quantity,
                'name' => substr(
                    $item->product->name ?? 'Produk PizzaMozza',
                    0,
                    50
                ),
            ];
        }

        $shippingCost = (int) round((float) $order->shipping_cost);

        if ($shippingCost > 0) {
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => $shippingCost,
                'quantity' => 1,
                'name' => 'Ongkos Kirim',
            ];
        }

        $grossAmount = (int) round((float) $order->total_price);
        $calculatedAmount = $itemTotal + $shippingCost;

        // Pastikan rincian item sama dengan total pesanan.
        if ($grossAmount !== $calculatedAmount) {
            Log::error('Midtrans amount mismatch saat membuat Snap Token.', [
                'order_id' => $order->id,
                'order_total' => $grossAmount,
                'calculated_total' => $calculatedAmount,
            ]);

            return back()->with(
                'error',
                'Total pesanan tidak sesuai dengan rincian produk. Silakan hubungi admin.'
            );
        }

        $midtransOrderId = 'PIZZAMOZZA-' . $order->id . '-' . time();

        $user = Auth::user();

        $params = [
            'transaction_details' => [
                'order_id' => $midtransOrderId,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
                'billing_address' => [
                    'address' => $order->address ?? '',
                ],
            ],
            'enabled_payments' => ['other_qris'],
            'callbacks' => [
                'finish' => route('payment.success'),
            ],
        ];

        try {
            $snapToken = Snap::getSnapToken($params);

            // Simpan token agar transaksi yang sama tidak dibuat berulang.
            $order->update([
                'payment_method' => 'qris',
                'snap_token' => $snapToken,
            ]);

            session()->put('payment_method', 'qris');
            session()->flash('snap_token', $snapToken);

            return redirect()->route('payment.index');
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap error', [
                'order_id' => $order->id,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return redirect()->route('payment.index')
                ->with(
                    'error',
                    'Gagal membuat pembayaran. Silakan coba lagi.'
                );
        }
    }

    /**
     * Menerima notifikasi pembayaran dari Midtrans.
     */
    public function notification(
        Request $request,
        OrderPaymentService $paymentService
    ) {
        $payload = $request->all();
        $signatureSecretKey = config('services.midtrans.signature_key');

        if (
            empty($signatureSecretKey) ||
            empty($payload['order_id']) ||
            empty($payload['status_code']) ||
            !isset($payload['gross_amount']) ||
            empty($payload['signature_key'])
        ) {
            return response()->json([
                'message' => 'Invalid notification data',
            ], 400);
        }

        $signature = hash(
            'sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            $signatureSecretKey
        );

        if (!hash_equals($signature, $payload['signature_key'])) {
            Log::warning('Midtrans notification signature tidak valid.');

            return response()->json([
                'message' => 'Invalid signature',
            ], 403);
        }

        $merchantId = config('services.midtrans.merchant_id');

        if (
            !empty($merchantId) &&
            isset($payload['merchant_id']) &&
            $payload['merchant_id'] !== $merchantId
        ) {
            return response()->json([
                'message' => 'Merchant ID mismatch',
            ], 403);
        }

        $midtransOrderId = $payload['order_id'];

        if (!preg_match('/^PIZZAMOZZA-(\d+)(?:-\d+)?$/', $midtransOrderId, $matches)) {
            return response()->json([
                'message' => 'Invalid order ID',
            ], 400);
        }

        $order = Order::find($matches[1]);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found',
            ], 404);
        }

        $receivedAmount = number_format(
            (float) $payload['gross_amount'],
            2,
            '.',
            ''
        );

        $expectedAmount = number_format(
            (float) $order->total_price,
            2,
            '.',
            ''
        );

        if ($receivedAmount !== $expectedAmount) {
            Log::warning('Midtrans notification amount mismatch.', [
                'order_id' => $order->id,
                'received_amount' => $receivedAmount,
                'expected_amount' => $expectedAmount,
            ]);

            return response()->json([
                'message' => 'Amount mismatch',
            ], 400);
        }

        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? '';

        if (
            $transactionStatus === 'settlement' ||
            (
                $transactionStatus === 'capture' &&
                $fraudStatus === 'accept'
            )
        ) {
            try {
                $paymentService->markAsPaid($order, [
                    'midtrans_transaction_id' => $payload['transaction_id'] ?? null,
                    'payment_type' => $payload['payment_type'] ?? null,
                ]);
            } catch (\RuntimeException $e) {
                Log::error('Gagal memproses pembayaran Midtrans.', [
                    'order_id' => $order->id,
                    'error' => $e->getMessage(),
                ]);

                return response()->json([
                    'message' => 'Payment processing failed',
                ], 500);
            }
        } else {
            Log::info('Status notifikasi Midtrans belum lunas.', [
                'order_id' => $order->id,
                'transaction_status' => $transactionStatus,
            ]);
        }

        return response()->json([
            'message' => 'Notification processed',
        ], 200);
    }

    /**
     * Memeriksa status pembayaran langsung ke Midtrans.
     */
    public function checkStatus(
        $id,
        OrderPaymentService $paymentService
    ) {
        $order = Order::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($order->payment_status === 'paid') {
            return back()->with('success', 'Pembayaran pesanan ini sudah lunas.');
        }

        if (!$order->snap_token) {
            return back()->with('error', 'Token pembayaran tidak ditemukan.');
        }

        try {
            $this->configureMidtrans();
            Config::$serverKey = config('services.midtrans.read_key');

            $lookupId = $order->midtrans_transaction_id ?: ('PIZZAMOZZA-' . $order->id);
            $midtransStatus = Transaction::status($lookupId);

            // Pastikan respons berasal dari transaksi pesanan ini (format lama maupun bertimestamp).
            $returnedOrderId = $midtransStatus->order_id ?? '';
            $isValidOrderId = $returnedOrderId === 'PIZZAMOZZA-' . $order->id
                || str_starts_with($returnedOrderId, 'PIZZAMOZZA-' . $order->id . '-');

            if (!$isValidOrderId) {
                return back()->with('error', 'ID transaksi Midtrans tidak cocok.');
            }

            // Pastikan nominal pembayaran sesuai dengan pesanan.
            $receivedAmount = number_format(
                (float) ($midtransStatus->gross_amount ?? 0),
                2,
                '.',
                ''
            );

            $expectedAmount = number_format(
                (float) $order->total_price,
                2,
                '.',
                ''
            );

            if ($receivedAmount !== $expectedAmount) {
                Log::warning('Midtrans status check amount mismatch.', [
                    'order_id' => $order->id,
                ]);

                return back()->with('error', 'Nominal transaksi tidak cocok.');
            }

            $transactionStatus = $midtransStatus->transaction_status ?? '';
            $fraudStatus = $midtransStatus->fraud_status ?? '';

            if (
                $transactionStatus === 'settlement' ||
                ($transactionStatus === 'capture' && $fraudStatus === 'accept')
            ) {
                $paymentService->markAsPaid($order, [
                    'midtrans_transaction_id' => $midtransStatus->transaction_id ?? null,
                    'payment_type' => $midtransStatus->payment_type ?? null,
                ]);
            } elseif (in_array($transactionStatus, ['pending', 'expire', 'cancel', 'deny'], true)) {
                DB::transaction(function () use ($order, $midtransStatus, $transactionStatus) {
                    $lockedOrder = Order::whereKey($order->id)
                        ->lockForUpdate()
                        ->first();

                    if (!$lockedOrder || $lockedOrder->payment_status === 'paid') {
                        return;
                    }

                    $updateData = [
                        'midtrans_transaction_id' => $midtransStatus->transaction_id ?? null,
                        'payment_type' => $midtransStatus->payment_type ?? null,
                    ];

                    if ($transactionStatus === 'pending') {
                        $updateData['payment_status'] = 'pending';
                    } else {
                        $updateData['payment_status'] = 'failed';
                    }

                    $lockedOrder->update($updateData);
                });
            }

            $order->refresh();

            if ($order->payment_status === 'paid') {
                return back()->with('success', 'Pembayaran berhasil dikonfirmasi oleh Midtrans.');
            }

            if ($order->payment_status === 'failed') {
                return back()->with('error', 'Pembayaran dinyatakan gagal atau kedaluwarsa.');
            }

            return back()->with('info', 'Pembayaran masih menunggu konfirmasi Midtrans.');
        } catch (\Throwable $e) {
            Log::error('Midtrans manual status check failed.', [
                'order_id' => $order->id,
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Gagal memeriksa pembayaran. Silakan coba beberapa saat lagi.'
            );
        }
    }

    /**
     * Halaman pembayaran berhasil.
     */
    public function success()
    {
        $orderId = session()->get('order_id');

        $order = null;

        if ($orderId) {
            $order = Order::with([
                'items.product',
                'items.variant'
            ])
                ->where('id', $orderId)
                ->where('user_id', Auth::id())
                ->first();
        }

        return view('payment.success', [
            'order' => $order,
        ]);
    }
}