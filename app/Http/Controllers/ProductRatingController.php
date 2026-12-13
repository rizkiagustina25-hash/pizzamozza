<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductReview;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductRatingController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['nullable', 'string', 'max:500'],
        ], [
            'rating.required' => 'Silakan pilih jumlah bintang terlebih dahulu.',
            'rating.integer' => 'Rating harus berupa angka.',
            'rating.min' => 'Rating minimal 1 bintang.',
            'rating.max' => 'Rating maksimal 5 bintang.',
            'review.max' => 'Ulasan maksimal 500 karakter.',
        ]);

        // Cari pesanan pelanggan yang sudah dibayar
        // dan memiliki produk yang sedang dinilai.
        $order = Order::where('user_id', Auth::id())
            ->whereNotNull('paid_at')
            ->whereHas('items', function ($query) use ($product) {
                $query->where('product_id', $product->id);
            })
            ->latest()
            ->first();

        // Tolak rating jika pelanggan belum membeli produk.
        if (!$order) {
            return back()->with(
                'error',
                'Kamu hanya bisa memberikan rating setelah membeli produk ini.'
            );
        }

        // Simpan atau perbarui rating.
        ProductReview::updateOrCreate(
            [
                'user_id' => Auth::id(),
                'product_id' => $product->id,
            ],
            [
                'order_id' => $order->id,
                'rating' => (int) $validated['rating'],
                'comment' => $validated['review'] ?? null,
            ]
        );

        return back()->with(
            'success',
            'Terima kasih! Rating dan ulasan kamu berhasil disimpan.'
        );
    }
}