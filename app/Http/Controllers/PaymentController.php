<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Menampilkan halaman pembayaran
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

        return view('payment.index', [
            'order' => $order,
            'total' => $order->total_price,
            'payment_method' => session()->get('payment_method'),
        ]);
    }

    /**
     * Memproses pembayaran
     */
    public function process(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:qris,cash',
        ]);

        $orderId = session()->get('order_id');

        if (!$orderId) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $stockError = DB::transaction(function () use ($orderId) {
            $order = Order::with('items')
                ->where('id', $orderId)
                ->where('user_id', Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_status === 'paid') {
                return null;
            }

            $quantitiesByProduct = $order->items
                ->groupBy('product_id')
                ->map(fn ($items) => $items->sum('quantity'));

            $products = Product::whereIn('id', $quantitiesByProduct->keys())
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($quantitiesByProduct as $productId => $qty) {
                $product = $products->get($productId);
                if (!$product || (int) $product->stock <= 0) {
                    $name = $product?->name ?? 'Produk';
                    return "Stok produk {$name} sedang habis.";
                }
                if ((int) $product->stock < $qty) {
                    return "Stok produk {$product->name} tidak mencukupi. Sisa stok: {$product->stock}.";
                }
            }

            foreach ($quantitiesByProduct as $productId => $qty) {
                $products->get($productId)->decrement('stock', $qty);
            }

            $order->update([
                'payment_status' => 'paid',
            ]);

            return null;
        });

        if ($stockError !== null) {
            return redirect()
                ->route('cart.index')
                ->with('error', $stockError);
        }

session()->forget('cart');

        session()->put(
            'payment_method',
            $request->payment_method
        );

        return redirect()->route('payment.success');
    }

    /**
     * Halaman pembayaran berhasil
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