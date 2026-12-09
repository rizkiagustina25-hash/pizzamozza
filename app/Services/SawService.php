<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SawCriteria;
use Illuminate\Support\Facades\DB;

class SawService
{
    /**
     * Hitung SAW lengkap (Matriks X, Normalisasi R, dan Skor Akhir V)
     * Nilai alternatif ditarik otomatis secara real-time dari data transaksi & produk.
     */
    public function calculate(): array
    {
        $criteria = SawCriteria::orderBy('order', 'asc')->get();
        $products = Product::all();

        if ($criteria->isEmpty() || $products->isEmpty()) {
            return [
                'criteria' => $criteria,
                'products' => $products,
                'matrix_x' => [],
                'matrix_r' => [],
                'ranks' => [],
                'max_min' => [],
            ];
        }

        $since = now()->subDays(30);

        // C1: Total Terjual Perbulan (quantity terjual 30 hari terakhir dari pesanan valid)
        $monthlySales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->where('orders.created_at', '>=', $since)
            ->select('order_items.product_id', DB::raw('SUM(order_items.quantity) as total_qty'))
            ->groupBy('order_items.product_id')
            ->pluck('total_qty', 'product_id');

        // C2: Rating Perbulan (rata-rata rating 30 hari terakhir)
        $monthlyRatings = DB::table('product_ratings')
            ->where('created_at', '>=', $since)
            ->select('product_id', DB::raw('AVG(rating) as avg_rating'))
            ->groupBy('product_id')
            ->pluck('avg_rating', 'product_id');

        // C3: Pemesanan Ulang (jumlah pesanan ulang oleh pelanggan yang sama dalam 30 hari terakhir)
        $repeatOrders = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', '!=', 'cancelled')
            ->where('orders.created_at', '>=', $since)
            ->select(
                'order_items.product_id',
                DB::raw('COUNT(DISTINCT orders.id) as total_orders'),
                DB::raw('COUNT(DISTINCT orders.user_id) as unique_users')
            )
            ->groupBy('order_items.product_id')
            ->get()
            ->mapWithKeys(function ($row) {
                return [$row->product_id => max(0, (int) $row->total_orders - (int) $row->unique_users)];
            });

        // Ambil nilai evaluasi manual jika ada
        $manualEvaluations = \App\Models\SawEvaluation::all()
            ->groupBy('product_id')
            ->map(fn ($items) => $items->pluck('value', 'criteria_id'));

        // 1. Matriks Keputusan (X)
        $matrixX = [];
        $criteriaValues = [];

        foreach ($products as $product) {
            $matrixX[$product->id] = [];

            foreach ($criteria as $c) {
                if (isset($manualEvaluations[$product->id][$c->id])) {
                    $val = (float) $manualEvaluations[$product->id][$c->id];
                } else {
                    $val = match (strtoupper($c->code)) {
                        'C1' => (float) ($monthlySales[$product->id] ?? 0),
                        'C2' => round((float) ($monthlyRatings[$product->id] ?? $product->average_rating ?? 0), 2),
                        'C3' => (float) ($repeatOrders[$product->id] ?? 0),
                        'C4' => (float) $product->price,
                        default => 0.0,
                    };
                }

                $matrixX[$product->id][$c->id] = $val;
                $criteriaValues[$c->id][$product->id] = $val;
            }
        }

        // Hitung Max dan Min per kriteria
        $maxMin = [];
        foreach ($criteria as $c) {
            $vals = $criteriaValues[$c->id] ?? [0];
            $nonZeroVals = array_filter($vals, fn ($v) => $v > 0);
            $maxMin[$c->id] = [
                'max' => count($vals) > 0 ? max($vals) : 1,
                'min' => count($nonZeroVals) > 0 ? min($nonZeroVals) : (count($vals) > 0 ? min($vals) : 1),
            ];
            if ($maxMin[$c->id]['max'] == 0) {
                $maxMin[$c->id]['max'] = 1;
            }
            if ($maxMin[$c->id]['min'] == 0) {
                $maxMin[$c->id]['min'] = 1;
            }
        }

        // 2. Normalisasi Bobot Kriteria (W_j = w_j / sum(w_j))
        $totalWeight = $criteria->sum('weight');
        $normalizedWeights = [];
        foreach ($criteria as $c) {
            $normalizedWeights[$c->id] = $totalWeight > 0
                ? ($c->weight / $totalWeight)
                : (1 / max(1, $criteria->count()));
        }

        // 3. Matriks Normalisasi (R) - gunakan presisi penuh
        // Benefit: R_ij = x_ij / max(x_j)
        // Cost:    R_ij = min(x_j) / x_ij
        $matrixR = [];
        foreach ($products as $product) {
            $matrixR[$product->id] = [];
            foreach ($criteria as $c) {
                $val = $matrixX[$product->id][$c->id] ?? 0;

                if ($c->type === 'cost') {
                    $min = $maxMin[$c->id]['min'];
                    $norm = $val > 0 ? ($min / $val) : 0;
                } else {
                    $max = $maxMin[$c->id]['max'];
                    $norm = $max > 0 ? ($val / $max) : 0;
                }

                $matrixR[$product->id][$c->id] = $norm;
            }
        }

        // 4. Perangkingan (V)
        // V_i = sum( W_j * R_ij )
        $ranks = [];
        foreach ($products as $product) {
            $v = 0;
            foreach ($criteria as $c) {
                $r = $matrixR[$product->id][$c->id] ?? 0;
                $w = $normalizedWeights[$c->id] ?? 0;
                $v += ($w * $r);
            }

            $ranks[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_price' => $product->price,
                'product_image' => $product->image,
                'score' => $v,
            ];
        }

        usort($ranks, fn ($a, $b) => $b['score'] <=> $a['score']);

        foreach ($ranks as $index => &$item) {
            $item['rank'] = $index + 1;
        }

        return [
            'criteria' => $criteria,
            'normalized_weights' => $normalizedWeights,
            'products' => $products,
            'matrix_x' => $matrixX,
            'matrix_r' => $matrixR,
            'ranks' => $ranks,
            'max_min' => $maxMin,
        ];
    }

    /**
     * Terapkan hasil perhitungan ke database produk
     * Mengupdate saw_score dan menandai Top N produk sebagai is_best_seller
     */
    public function applyResults(int $topN = 3): array
    {
        $results = $this->calculate();
        $ranks = $results['ranks'];

        if (empty($ranks)) {
            return ['status' => false, 'message' => 'Tidak ada data produk/kriteria untuk dihitung.'];
        }

        DB::transaction(function () use ($ranks, $topN) {
            Product::query()->update([
                'is_best_seller' => false,
                'saw_score' => null,
            ]);

            foreach ($ranks as $index => $item) {
                $isBest = ($index < $topN && $item['score'] > 0);
                Product::where('id', $item['product_id'])->update([
                    'saw_score' => round($item['score'], 6),
                    'is_best_seller' => $isBest,
                ]);
            }
        });

        return [
            'status' => true,
            'message' => "Hasil perankingan SAW (Top {$topN} Best Seller) berhasil diterapkan ke database!",
            'top_product' => $ranks[0]['product_name'] ?? null,
            'top_score' => isset($ranks[0]['score']) ? round($ranks[0]['score'], 4) : null,
        ];
    }
}
