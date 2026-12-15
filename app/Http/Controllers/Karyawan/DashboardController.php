<?php

namespace App\Http\Controllers\Karyawan;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Karyawan hanya dapat melihat pesanan 1 bulan terakhir
        // (aturan yang sama dengan halaman Pesanan).
        $orderQuery = fn () => Order::where(
            'created_at',
            '>=',
            now()->subMonth()->startOfDay()
        );

        // Jumlah pesanan per status dalam 1 query.
        $statusCounts = $orderQuery()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Pembayaran tunai yang belum dikonfirmasi (pesanan belum dibatalkan).
        $tunaiBelumDikonfirmasi = $orderQuery()
            ->where('payment_method', 'cash')
            ->where('payment_status', 'pending')
            ->where('status', '!=', 'cancelled')
            ->count();

        $lowStock = ProductController::LOW_STOCK;

        $stats = [
            'totalProduk'            => Product::count(),
            'readyStock'             => Product::where('stock', '>', 0)->count(),
            'totalPesanan'           => (int) $statusCounts->sum(),
            'pesananPending'         => (int) ($statusCounts['pending'] ?? 0),
            'pesananProcessing'      => (int) ($statusCounts['processing'] ?? 0),
            'pesananShipped'         => (int) ($statusCounts['shipped'] ?? 0),
            'pesananCompleted'       => (int) ($statusCounts['completed'] ?? 0),
            'tunaiBelumDikonfirmasi' => $tunaiBelumDikonfirmasi,
            'stokMenipis'            => Product::whereBetween('stock', [1, $lowStock])->count(),
            'stokHabis'              => Product::where('stock', 0)->count(),
            'lowStock'               => $lowStock,
        ];

        // Produk yang stoknya menipis atau habis, yang terendah dulu.
        $produkStokRendah = Product::where('stock', '<=', $lowStock)
            ->orderBy('stock')
            ->orderBy('name')
            ->take(5)
            ->get();

        $produkTerbaru = Product::with('variants')
            ->latest()
            ->take(5)
            ->get();

        $pesananTerbaru = $orderQuery()
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('karyawan.dashboard', $stats + [
            'produkTerbaru'    => $produkTerbaru,
            'produkStokRendah' => $produkStokRendah,
            'pesananTerbaru'   => $pesananTerbaru,
        ]);
    }
}
