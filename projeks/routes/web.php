<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MidtransController;

// ==========================================
// HALAMAN BERANDA
// ==========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// ==========================================
// DETAIL PRODUK (KATALOG)
// ==========================================

Route::get('/produk/{product}', [CatalogController::class, 'show'])
    ->name('catalog.show');

// ==========================================
// WEBHOOK MIDTRANS
// Di luar middleware auth dan admin
// ==========================================

Route::post('/midtrans/notification', [MidtransController::class, 'notification'])
    ->name('midtrans.notification');

// ==========================================
// AUTHENTICATION (BELUM LOGIN)
// ==========================================

Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    // REGISTER
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});

// ==========================================
// HALAMAN SETELAH LOGIN
// ==========================================

Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::get('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ======================================
    // PEMBELI
    // ======================================

    // CHECKOUT
    Route::post('/checkout/{product}', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/{order}', [CheckoutController::class, 'show'])
        ->name('checkout.show');

    // RIWAYAT PESANAN
    Route::get('/riwayat', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/riwayat/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    // ======================================
    // ADMIN SAJA
    // ======================================

    Route::middleware('admin')->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // CRUD PRODUK
        Route::resource('products', ProductController::class);

    });

});
