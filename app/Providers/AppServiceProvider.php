<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Lencana jumlah pesanan menunggu pada menu Pesanan (layout karyawan).
        // Query hanya berjalan saat layout dirender.
        View::composer('layouts.karyawan', function ($view) {
            $view->with(
                'pendingOrdersBadge',
                Order::where('status', 'pending')
                    ->where('created_at', '>=', now()->subMonth()->startOfDay())
                    ->count()
            );
        });
    }
}
