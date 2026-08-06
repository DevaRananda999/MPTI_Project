<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\Gudang;
use App\Http\Controllers\Shop;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Toko Sembako Nurbaya
|--------------------------------------------------------------------------
*/

// Landing Page
Route::get('/', [Shop\ShopController::class, 'landing'])->name('landing');

// ========================================
// AUTH ROUTES (Guest only)
// ========================================
Route::middleware('guest.firebase')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('forgot-password');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot-password.process');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========================================
// OWNER ROUTES
// ========================================
Route::prefix('owner')->name('owner.')->middleware(['firebase.auth', 'role:owner'])->group(function () {
    Route::get('/dashboard', [Owner\DashboardController::class, 'index'])->name('dashboard');

    // Produk
    Route::resource('produk', Owner\ProductController::class);

    // Kategori
    Route::resource('kategori', Owner\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    // Stok
    Route::get('/stok', [Owner\StockController::class, 'index'])->name('stok.index');
    Route::post('/stok/masuk', [Owner\StockController::class, 'stockIn'])->name('stok.masuk');
    Route::post('/stok/keluar', [Owner\StockController::class, 'stockOut'])->name('stok.keluar');
    Route::get('/stok/riwayat', [Owner\StockController::class, 'history'])->name('stok.riwayat');

    // Pelanggan
    Route::get('/pelanggan', [Owner\CustomerController::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/{id}', [Owner\CustomerController::class, 'show'])->name('pelanggan.show');
    Route::delete('/pelanggan/{id}', [Owner\CustomerController::class, 'destroy'])->name('pelanggan.destroy');

    // Pesanan
    Route::get('/pesanan', [Owner\OrderController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [Owner\OrderController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{id}/status', [Owner\OrderController::class, 'updateStatus'])->name('pesanan.status');

    // Laporan
    Route::get('/laporan', [Owner\ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [Owner\ReportController::class, 'exportPdf'])->name('laporan.export-pdf');
    Route::get('/laporan/export-excel', [Owner\ReportController::class, 'exportExcel'])->name('laporan.export-excel');

    // Setting
    Route::get('/setting', [Owner\SettingController::class, 'index'])->name('setting.index');
    Route::put('/setting', [Owner\SettingController::class, 'update'])->name('setting.update');

    // Activity Log
    Route::get('/activity-log', [Owner\ActivityLogController::class, 'index'])->name('activity-log.index');
    Route::delete('/activity-log', [Owner\ActivityLogController::class, 'clear'])->name('activity-log.clear');
});

// ========================================
// GUDANG ROUTES
// ========================================
Route::prefix('gudang')->name('gudang.')->middleware(['firebase.auth', 'role:gudang'])->group(function () {
    Route::get('/dashboard', [Gudang\DashboardController::class, 'index'])->name('dashboard');

    // Produk
    Route::resource('produk', Gudang\ProductController::class);

    // Kategori
    Route::resource('kategori', Gudang\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);

    // Stok
    Route::get('/stok', [Gudang\StockController::class, 'index'])->name('stok.index');
    Route::post('/stok/masuk', [Gudang\StockController::class, 'stockIn'])->name('stok.masuk');
    Route::post('/stok/keluar', [Gudang\StockController::class, 'stockOut'])->name('stok.keluar');
    Route::get('/stok/riwayat', [Gudang\StockController::class, 'history'])->name('stok.riwayat');

    // Pesanan (Read only)
    Route::get('/pesanan', [Gudang\OrderController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [Gudang\OrderController::class, 'show'])->name('pesanan.show');
});

// ========================================
// SHOP / PELANGGAN ROUTES
// ========================================
Route::prefix('shop')->name('shop.')->group(function () {
    // Public catalog
    Route::get('/', [Shop\ShopController::class, 'index'])->name('index');
    Route::get('/produk/{id}', [Shop\ShopController::class, 'show'])->name('produk.show');

    // Authenticated pelanggan features ONLY
    Route::middleware(['firebase.auth', 'role:pelanggan'])->group(function () {
        // Cart
        Route::get('/cart', [Shop\CartController::class, 'index'])->name('cart');
        Route::post('/cart/add', [Shop\CartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/{productId}', [Shop\CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/{productId}', [Shop\CartController::class, 'remove'])->name('cart.remove');

        // Checkout
        Route::get('/checkout', [Shop\CheckoutController::class, 'index'])->name('checkout');
        Route::post('/checkout', [Shop\CheckoutController::class, 'process'])->name('checkout.process');

        // Pesanan
        Route::get('/pesanan', [Shop\OrderController::class, 'index'])->name('pesanan.index');
        Route::get('/pesanan/{id}', [Shop\OrderController::class, 'show'])->name('pesanan.show');
        Route::post('/pesanan/{id}/bukti', [Shop\OrderController::class, 'uploadBukti'])->name('pesanan.bukti');
        Route::patch('/pesanan/{id}/status', [Shop\OrderController::class, 'updateStatus'])->name('pesanan.status');

        // Profil
        Route::get('/profil', [Shop\ProfileController::class, 'index'])->name('profil');
        Route::put('/profil', [Shop\ProfileController::class, 'update'])->name('profil.update');
    });
});
