<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLERS
|--------------------------------------------------------------------------
*/

// Authentication
use App\Http\Controllers\AuthController;

// Customer / Public
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductRatingController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;

// Admin
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\SawController;
use App\Http\Controllers\Admin\BestSellerController;

// Karyawan
use App\Http\Controllers\Karyawan\ProductController as KaryawanProductController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\Karyawan\OrderController as KaryawanOrderController;
use App\Http\Controllers\Karyawan\ProfileController as KaryawanProfileController;


/*
|--------------------------------------------------------------------------
| PUBLIC / CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $products = \App\Models\Product::with(['variants', 'ratings'])
        ->orderByDesc('is_best_seller')
        ->latest()
        ->get();

    return view('welcome', compact('products'));
})->name('home');

Route::get('/dashboard', [CustomerDashboardController::class, 'index'])
    ->middleware(['auth', 'role:pelanggan'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset.form');
    Route::put('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset.update');
});


/*
|--------------------------------------------------------------------------
| PRODUK & RATING CUSTOMER
|--------------------------------------------------------------------------
*/

Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show'])->name('products.show');
Route::post('/produk/{product}/rating', [ProductRatingController::class, 'store'])
    ->middleware('auth')
    ->name('products.rating.store');


/*
|--------------------------------------------------------------------------
| CART, PESANAN, CHECKOUT & PAYMENT CUSTOMER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/{key}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{key}', [CartController::class, 'remove'])->name('cart.remove');
    Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');

    // Pesanan
    Route::get('/pesanan/{id}', [CustomerOrderController::class, 'show'])->name('customer.orders.show');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Payment
    Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
    Route::post('/payment', [PaymentController::class, 'process'])->name('payment.process');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');

    // Periksa status pembayaran Midtrans
    Route::post('/pesanan/{id}/periksa-pembayaran', [PaymentController::class, 'checkStatus'])
        ->name('customer.orders.check-payment');
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard Admin
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Master Data
        Route::resource('/employees', EmployeeController::class)->names('employees');
        Route::resource('/customers', CustomerController::class)->names('customers');
        Route::resource('/products', AdminProductController::class)->names('products');

        // Kelola Pesanan Admin
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

        Route::put('/orders/{order}/confirm-cash-payment', [AdminOrderController::class, 'confirmCashPayment'])
            ->name('orders.confirmCashPayment');

        // Laporan Penjualan
        Route::get('/laporan-penjualan', [SalesReportController::class, 'index'])->name('sales-report.index');
        Route::get('/laporan-penjualan/refresh', [SalesReportController::class, 'refresh'])->name('sales-report.refresh');

        // SPK Metode SAW
        Route::get('/saw', [SawController::class, 'index'])->name('saw.index');
        Route::post('/saw/criteria', [SawController::class, 'storeCriteria'])->name('saw.criteria.store');
        Route::put('/saw/criteria/{id}', [SawController::class, 'updateCriteria'])->name('saw.criteria.update');
        Route::delete('/saw/criteria/{id}', [SawController::class, 'destroyCriteria'])->name('saw.criteria.destroy');
        Route::post('/saw/evaluations', [SawController::class, 'saveEvaluations'])->name('saw.evaluations.save');
        Route::post('/saw/apply', [SawController::class, 'apply'])->name('saw.apply');

        // Best Seller dengan Metode SAW
        Route::get('/best-seller', [BestSellerController::class, 'index'])
            ->name('best-seller.index');
    });


/*
|--------------------------------------------------------------------------
| KARYAWAN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:karyawan'])
    ->prefix('karyawan')
    ->name('karyawan.')
    ->group(function () {
        Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])
            ->name('dashboard');

        // Kelola Produk Karyawan (lihat, tambah, ubah, hapus)
        Route::resource('products', KaryawanProductController::class)
            ->except(['show']);

        // Kelola Pesanan Karyawan
        Route::get('/orders', [KaryawanOrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/{order}', [KaryawanOrderController::class, 'show'])
            ->name('orders.show');

        Route::put('/orders/{order}/status', [KaryawanOrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::put('/orders/{order}/confirm-cash-payment', [KaryawanOrderController::class, 'confirmCashPayment'])
            ->name('orders.confirmCashPayment');

        // Profil Karyawan
        Route::get('/profile', [KaryawanProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [KaryawanProfileController::class, 'update'])
            ->name('profile.update');
    });


/*
|--------------------------------------------------------------------------
| MIDTRANS NOTIFICATION
|--------------------------------------------------------------------------
*/

Route::post('/midtrans/notification', [
    PaymentController::class,
    'notification'
])->name('midtrans.notification');