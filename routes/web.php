<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TestingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Storefront Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('shop.home');
Route::get('/katalog', [HomeController::class, 'catalog'])->name('shop.catalog');
Route::get('/produk/{slug}', [HomeController::class, 'showProduct'])->name('shop.product');
Route::get('/lacak-pesanan', [HomeController::class, 'trackOrder'])->name('shop.track');

// Shopping Cart (Session Cart)
Route::prefix('keranjang')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/tambah', [CartController::class, 'add'])->name('add');
    Route::post('/update', [CartController::class, 'update'])->name('update');
    Route::post('/hapus', [CartController::class, 'remove'])->name('remove');
    Route::post('/kosongkan', [CartController::class, 'clear'])->name('clear');
});

// Prototype Testing & SUS Evaluation (Academic / Thesis Testing)
Route::get('/pengujian-sistem', [TestingController::class, 'index'])->name('testing.index');
Route::post('/pengujian-sistem/sus', [TestingController::class, 'storeSus'])->name('testing.sus.store');

/*
|--------------------------------------------------------------------------
| Unified Authentication (Customer Registration & Role-Based Login)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Forgot & Reset Password (Available for both Customers & Admins)
Route::get('/lupa-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// Legacy /admin/login redirects seamlessly to unified /login (or /admin if already admin)
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Authenticated Customer Routes (Protected Buyer Data & Checkout)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/akun', [AccountController::class, 'index'])->name('account.index');
    Route::put('/akun/profil', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::put('/akun/password', [AccountController::class, 'updatePassword'])->name('account.password.update');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/pesanan/{orderNumber}', [CheckoutController::class, 'invoice'])->name('order.invoice');
    Route::post('/pesanan/{orderNumber}/bukti', [CheckoutController::class, 'uploadProof'])->name('order.uploadProof');
});

/*
|--------------------------------------------------------------------------
| Admin Protected Back-Office Routes (Admin & Staff Only)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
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
    Route::get('/laporan/cetak', [ReportController::class, 'print'])->name('reports.print');

    // Store Bank & Contact Settings
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');
    Route::put('/pengaturan/email', [SettingController::class, 'updateAdminEmail'])->name('settings.email');
    Route::put('/pengaturan/smtp', [SettingController::class, 'updateSmtp'])->name('settings.smtp');
});
