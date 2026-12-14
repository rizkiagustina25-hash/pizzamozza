<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Models\Order;
use App\Services\OrderPaymentService;
use Illuminate\Http\Request;

/**
 * Pesanan untuk role karyawan.
 *
 * Mewarisi controller admin agar logika ubah status dan konfirmasi
 * pembayaran tunai tetap satu sumber. Karyawan hanya dapat mengakses
 * pesanan 1 bulan terakhir, dan batas itu dijaga di semua aksi.
 */
class OrderController extends AdminOrderController
{
    /**
     * Daftar pesanan (1 bulan terakhir) dengan filter dan paginasi.
     */
    public function index(Request $request)
    {
        $request->validate([
            'date' => 'nullable|date',
            'status' => 'nullable|in:pending,processing,shipped,completed,cancelled',
            'payment_status' => 'nullable|in:pending,paid',
            'payment_method' => 'nullable|in:cash,qris',
        ]);

        $query = Order::with('user')
            ->withCount('items')
            ->where('created_at', '>=', $this->minDate());

        if ($request->period === 'today') {
            $query->whereDate('created_at', today());
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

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

        // Ringkasan seluruh hasil filter (bukan hanya halaman ini).
        $totalOrders = (clone $query)->count();
        $totalAmount = (clone $query)->sum('total_price');

        $orders = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('karyawan.orders.index', compact(
            'orders',
            'totalOrders',
            'totalAmount'
        ));
    }

    /**
     * Detail pesanan.
     */
    public function show(Request $request, Order $order)
    {
        $this->ensureWithinRange($order);

        $order->load([
            'user',
            'items.product',
            'items.variant',
        ]);

        return view('karyawan.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->ensureWithinRange($order);

        return parent::updateStatus($request, $order);
    }

    public function confirmCashPayment(
        Order $order,
        OrderPaymentService $paymentService
    ) {
        $this->ensureWithinRange($order);

        return parent::confirmCashPayment($order, $paymentService);
    }

    private function minDate()
    {
        return now()->subMonth()->startOfDay();
    }

    private function ensureWithinRange(Order $order): void
    {
        if ($order->created_at && $order->created_at->lt($this->minDate())) {
            abort(403, 'Karyawan hanya dapat mengakses data pesanan 1 bulan terakhir.');
        }
    }
}
