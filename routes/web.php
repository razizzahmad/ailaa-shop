<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TestingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storefront Routes (Customer Facing - No Account Required)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('shop.home');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('shop.catalog');
Route::get('/produk/{slug}', [HomeController::class, 'showProduct'])->name('shop.product');
Route::get('/lacak-pesanan', [HomeController::class, 'trackOrder'])->name('shop.track');

// Shopping Cart (Guest Cart in Session)
Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah', [CartController::class, 'add'])->name('add');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/hapus', [CartController::class, 'remove'])->name('remove');
    Route::post('/kosongkan', [CartController::class, 'clear'])->name('clear');
});

// Checkout & Order Tracking
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/pesanan/{orderNumber}', [CheckoutController::class, 'invoice'])->name('order.invoice');
Route::post('/pesanan/{orderNumber}/bukti', [CheckoutController::class, 'uploadProof'])->name('order.uploadProof');

// Prototype Testing & SUS Evaluation (Academic / Thesis Testing)
Route::get('/pengujian-sistem', [TestingController::class, 'index'])->name('testing.index');
Route::post('/pengujian-sistem/sus', [TestingController::class, 'storeSus'])->name('testing.sus.store');

/*
|--------------------------------------------------------------------------
| Admin Authentication
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Admin Protected Back-Office Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Inventory Management & Stock Alerts
    Route::prefix('inventori')->name('inventory.')->group(function () {
        Route::get('/', [InventoryController::class, 'index'])->name('index');
        Route::post('/restock', [InventoryController::class, 'restock'])->name('restock');
        Route::get('/riwayat', [InventoryController::class, 'logs'])->name('logs');
    });

    // Product Management (CRUD & Variants)
    Route::prefix('produk')->name('products.')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/tambah', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // Order Management
    Route::prefix('pesanan')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{id}', [OrderController::class, 'show'])->name('show');
        Route::put('/{id}/status', [OrderController::class, 'updateStatus'])->name('updateStatus');
        Route::get('/{id}/cetak', [OrderController::class, 'print'])->name('print');
    });

    // Sales Reports
    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');
});
