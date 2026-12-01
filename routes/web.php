<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

// Public
Route::get('/', fn() => view('user.home'));
Route::get('/produk', [ProductController::class, 'index'])->name('produk.index');
Route::get('/produk/{id}', [ProductController::class, 'detail'])->name('produk.detail');

// Auth Laravel (login, register, logout, dll)
Auth::routes();

// Redirect setelah login (wajib ada karena dipakai LoginController)
Route::get('/home', function () {
    return redirect('/produk');
})->name('home');

// User (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/qty/{id}', [CartController::class, 'updateQty'])->name('cart.qty');

    Route::get('/checkout', [OrderController::class, 'checkout'])->name('order.checkout');
    Route::post('/checkout', [OrderController::class, 'store'])->name('order.store');
    Route::get('/riwayat', [OrderController::class, 'riwayat'])->name('order.riwayat');
});

// Admin
Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/produk', [ProductController::class, 'adminIndex'])->name('admin.produk');
    Route::get('/produk/tambah', [ProductController::class, 'create'])->name('admin.produk.create');
    Route::post('/produk', [ProductController::class, 'store'])->name('admin.produk.store');
    Route::get('/produk/edit/{id}', [ProductController::class, 'edit'])->name('admin.produk.edit');
    Route::put('/produk/{id}', [ProductController::class, 'update'])->name('admin.produk.update');
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('admin.produk.destroy');
    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('admin.orders');
    Route::post('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.status');
});

// SEMENTARA: hapus setelah selesai diperiksa
Route::get('/cek-db', function () {
    return [
        'koneksi'       => config('database.default'),
        'database'      => DB::connection()->getDatabaseName(),
        'DB_NAME'       => env('DB_NAME'),
        'DB_DATABASE'   => env('DB_DATABASE'),
        'jumlah_produk' => DB::table('products')->count(),
        'migrasi'       => DB::table('migrations')->pluck('migration'),
    ];
});