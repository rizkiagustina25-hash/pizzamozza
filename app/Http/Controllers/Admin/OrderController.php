<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Services\OrderPaymentService;
use RuntimeException;

class OrderController extends Controller
{
    /**
     * Menampilkan semua pesanan.
     * Karyawan hanya dapat melihat pesanan 1 bulan terakhir.
     */
    public function index(Request $request)
    {
        $isKaryawan = $request->user()?->role === 'karyawan';
        $minKaryawanDate = now()->subMonth()->startOfDay();

        $query = Order::with([
            'user',
            'items.product',
            'items.variant',
        ]);

        // Pembatasan hak akses karyawan.
        if ($isKaryawan) {
            $query->where('created_at', '>=', $minKaryawanDate);
        }

        // Filter pesanan hari ini.
        if ($request->period === 'today') {
            $query->whereDate('created_at', today());
        }

        // Filter berdasarkan tanggal.
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        // Filter berdasarkan status pesanan.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan status pembayaran.
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Pencarian nama pelanggan atau ID pesanan.
        if ($request->filled('search')) {
            $search = trim($request->search);
            $numericId = preg_replace('/[^0-9]/', '', $search);

            $query->where(function ($q) use ($search, $numericId) {

                $q->where('id', $search);

                if ($numericId !== '') {
                    $q->orWhere('id', (int) $numericId);
                }

                $q->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%');
                });
            });
        }

        $orders = $query
            ->latest()
            ->get();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Menampilkan detail pesanan.
     */
    public function show(Request $request, Order $order)
    {
        if (
            $request->user()?->role === 'karyawan' &&
            $order->created_at &&
            $order->created_at->lt(now()->subMonth()->startOfDay())
        ) {
            abort(
                403,
                'Karyawan hanya dapat mengakses data pesanan 1 bulan terakhir.'
            );
        }

        $order->load([
            'user',
            'items.product',
            'items.variant',
        ]);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Mengubah status pesanan.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,completed,cancelled',
            'cancellation_reason' => 'required_if:status,cancelled|nullable|string|max:1000',
        ], [
            'cancellation_reason.required_if' => 'Alasan pembatalan wajib diisi.',
            'cancellation_reason.max' => 'Alasan pembatalan maksimal 1000 karakter.',
        ]);

        $order->update([
            'status' => $request->status,

            'cancellation_reason' => $request->status === 'cancelled'
                ? $request->cancellation_reason
                : null,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Mengonfirmasi pembayaran tunai.
     */
    
public function confirmCashPayment(
    Order $order,
    OrderPaymentService $paymentService
) {
    if ($order->payment_method !== 'cash') {
        return back()->with(
            'error',
            'Pesanan ini bukan menggunakan pembayaran tunai.'
        );
    }

    if ($order->payment_status !== 'pending') {
        return back()->with(
            'error',
            'Status pembayaran pesanan ini tidak dapat diubah.'
        );
    }

    if ($order->status === 'cancelled') {
        return back()->with(
            'error',
            'Pesanan yang dibatalkan tidak dapat dikonfirmasi pembayarannya.'
        );
    }

    try {
        $updated = $paymentService->markAsPaid($order);

        if (!$updated) {
            return back()->with(
                'error',
                'Pembayaran pesanan ini sudah dikonfirmasi sebelumnya.'
            );
        }

        return back()->with(
            'success',
            'Pembayaran tunai berhasil dikonfirmasi dan stok produk telah diperbarui.'
        );
    } catch (RuntimeException $e) {
        return back()->with('error', $e->getMessage());
    }
}
}