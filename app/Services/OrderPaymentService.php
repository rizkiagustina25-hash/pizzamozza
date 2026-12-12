<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderPaymentService
{
    /**
     * Tandai pesanan lunas dan kurangi stok satu kali.
     * Pemanggil tetap harus memastikan pembayaran benar-benar berhasil.
     */
    public function markAsPaid(Order $order, array $paymentData = []): bool
    {
        return DB::transaction(function () use ($order, $paymentData) {
            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Status paid menjadi pengaman agar stok tidak dipotong dua kali.
            if ($lockedOrder->payment_status === 'paid') {
                return false;
            }

            if ($lockedOrder->status === 'cancelled') {
                throw new RuntimeException(
                    'Pesanan yang dibatalkan tidak dapat dikonfirmasi pembayarannya.'
                );
            }

            $items = $lockedOrder->items()->get();

            if ($items->isEmpty()) {
                throw new RuntimeException('Pesanan tidak memiliki item.');
            }

            $quantities = $items
                ->groupBy('product_id')
                ->map(fn ($productItems) => $productItems->sum('quantity'));

            $products = Product::whereIn('id', $quantities->keys())
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // Pastikan seluruh produk tersedia dan stok mencukupi sebelum mengurangi.
            foreach ($quantities as $productId => $quantity) {
                $product = $products->get($productId);

                if (!$product) {
                    throw new RuntimeException(
                        "Produk dengan ID {$productId} tidak ditemukan."
                    );
                }

                if ($product->stock < $quantity) {
                    throw new RuntimeException(
                        "Stok produk {$product->name} tidak mencukupi."
                    );
                }
            }

            foreach ($quantities as $productId => $quantity) {
                $products->get($productId)->decrement('stock', $quantity);
            }

            $updateData = [
                'payment_status' => 'paid',
                'paid_at' => now(),
            ];

            foreach (['midtrans_transaction_id', 'payment_type'] as $field) {
                if (array_key_exists($field, $paymentData)) {
                    $updateData[$field] = $paymentData[$field];
                }
            }

            $lockedOrder->update($updateData);

            return true;
        });
    }
}