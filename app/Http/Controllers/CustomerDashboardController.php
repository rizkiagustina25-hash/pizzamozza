<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Services\SpkCalculationService;
use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function __construct(
        private readonly SpkCalculationService $spkService
    ) {}

    public function index()
    {
        $products = Product::with('variants')
            ->latest()
            ->get();

        $allOrders = Order::where('user_id', Auth::id())
            ->with('items.product')
            ->latest()
            ->get();

        // Menghitung pesanan yang sedang diproses
        $processingCount = $allOrders
            ->where('status', 'processing')
            ->count();

        // Menghitung pesanan yang menunggu pembayaran
        $pendingCount = $allOrders
            ->where('status', 'pending')
            ->count();

        // Mengambil 5 pesanan terbaru
        $latestOrders = $allOrders->take(5);

        // Rekomendasi Best Seller dari SPK
        $bestSellers = $this->spkService->getLatestBestSellers(5);

        return view('dashboard', compact(
            'products',
            'allOrders',
            'processingCount',
            'pendingCount',
            'latestOrders',
            'bestSellers'
        ));
    }
}
