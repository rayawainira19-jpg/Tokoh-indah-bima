<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CashierController;
use App\Http\Controllers\Owner;
use App\Http\Controllers\StaffOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AuthController::class, 'home'])->name('dashboard');
});

// Area kasir: transaksi POS, transaksi berjalan, riwayat, dan stok.
Route::middleware(['auth', 'role:cashier'])->prefix('kasir')->name('cashier.')->group(function () {
    Route::get('/', [CashierController::class, 'dashboard'])->name('dashboard');
    Route::get('/transaksi-baru', [CashierController::class, 'create'])->name('pos');
    Route::post('/transaksi-baru', [CashierController::class, 'store'])->name('pos.store');
    Route::get('/riwayat', [CashierController::class, 'history'])->name('history');
    Route::get('/stok', [CashierController::class, 'stock'])->name('stock');
});

// Proses transaksi internal. Tidak ada pesanan online atau akun pelanggan.
Route::middleware(['auth', 'role:owner,cashier'])->prefix('petugas/transaksi')->name('staff.transactions.')->group(function () {
    Route::get('/', [StaffOrderController::class, 'index'])->name('index');
    Route::get('/{order}', [StaffOrderController::class, 'show'])->name('show');
    Route::patch('/{order}/status', [StaffOrderController::class, 'status'])->name('status');
    Route::get('/{order}/struk', [StaffOrderController::class, 'receipt'])->name('receipt');
});

// Area pemilik.
Route::middleware(['auth', 'role:owner'])->prefix('pemilik')->name('owner.')->group(function () {
    Route::get('/', Owner\DashboardController::class)->name('dashboard');

    Route::resource('kategori', Owner\CategoryController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('categories')->parameters(['kategori' => 'category']);
    Route::resource('produk', Owner\ProductController::class)
        ->except('show')
        ->names('products')->parameters(['produk' => 'product']);
    Route::delete('/foto/{image}', [Owner\ProductController::class, 'destroyImage'])->name('images.destroy');
    Route::resource('promo', Owner\PromotionController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->names('promotions')->parameters(['promo' => 'promotion']);

    Route::get('/kasir', [Owner\UserController::class, 'cashiers'])->name('cashiers.index');
    Route::post('/kasir', [Owner\UserController::class, 'store'])->name('cashiers.store');
    Route::put('/kasir/{user}', [Owner\UserController::class, 'update'])->name('cashiers.update');

    Route::get('/laporan', [Owner\ReportController::class, 'index'])->name('reports');
    Route::get('/laporan/ekspor', [Owner\ReportController::class, 'export'])->name('reports.export');
    Route::get('/transaksi', [Owner\ReportController::class, 'index'])->name('transactions');

    Route::get('/pengaturan', [Owner\SettingController::class, 'index'])->name('settings');
    Route::put('/pengaturan', [Owner\SettingController::class, 'update'])->name('settings.update');
});
