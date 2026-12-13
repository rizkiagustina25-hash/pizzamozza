<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;

class SpkCalculationService
{
    /**
     * Mengambil daftar produk Best Seller berdasarkan flag is_best_seller
     * atau urutan produk terbaru jika belum ada yang ditandai.
     */
    public function getLatestBestSellers(int $limit = 5): Collection
    {
        $bestSellers = Product::with('variants')
            ->where('is_best_seller', true)
            ->latest()
            ->take($limit)
            ->get();

        if ($bestSellers->isEmpty()) {
            return Product::with('variants')
                ->latest()
                ->take($limit)
                ->get();
        }

        return $bestSellers;
    }
}