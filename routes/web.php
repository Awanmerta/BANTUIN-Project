<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MitraController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showAuth'])->name('auth');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::get('/pesanan/{pesanan}/bukti', [CustomerController::class, 'showOrderProof'])
    ->middleware('auth')
    ->name('pesanan.bukti');

Route::middleware(['auth', 'role:pengguna'])->group(function (): void {
    Route::get('/customer', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('/customer/teknisi', [CustomerController::class, 'search'])->name('customer.teknisi.search');
    Route::post('/customer/pesanan', [CustomerController::class, 'storeOrder'])->name('customer.pesanan.store');
    Route::get('/customer/pesanan', [CustomerController::class, 'orders'])->name('customer.pesanan');
    Route::post('/customer/pesanan/{pesanan}/selesai', [CustomerController::class, 'completeOrder'])->name('customer.pesanan.selesai');
    Route::post('/customer/pesanan/{pesanan}/ulasan', [CustomerController::class, 'storeReview'])->name('customer.pesanan.ulasan');
    Route::get('/customer/riwayat', [CustomerController::class, 'history'])->name('customer.riwayat');
});

Route::middleware(['auth', 'role:teknisi'])->group(function (): void {
    Route::get('/mitra', [MitraController::class, 'index'])->name('mitra.index');
    Route::patch('/mitra/ketersediaan', [MitraController::class, 'updateAvailability'])->name('mitra.ketersediaan');
    Route::post('/mitra/pesanan/{pesanan}/terima', [MitraController::class, 'acceptOrder'])->name('mitra.pesanan.terima');
    Route::post('/mitra/pesanan/{pesanan}/tolak', [MitraController::class, 'rejectOrder'])->name('mitra.pesanan.tolak');
    Route::post('/mitra/pesanan/{pesanan}/bukti', [MitraController::class, 'uploadProof'])->name('mitra.pesanan.bukti');
});

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::patch('/admin/mitra/{teknisi}/verifikasi', [AdminController::class, 'verifyMitra'])->name('admin.mitra.verifikasi');
    Route::post('/admin/kategori', [AdminController::class, 'storeCategory'])->name('admin.kategori.store');
    Route::patch('/admin/kategori/{kategori}/toggle', [AdminController::class, 'toggleCategory'])->name('admin.kategori.toggle');
    Route::post('/admin/transaksi/{pesanan}/cairkan', [AdminController::class, 'releasePayout'])->name('admin.transaksi.cairkan');
    Route::get('/admin/mitra/{teknisi}/dokumen/{index}', [AdminController::class, 'showMitraDocument'])
        ->whereNumber('index')
        ->name('admin.mitra.dokumen');
    Route::get('/admin/mitra/{teknisi}/video', [AdminController::class, 'showMitraVideo'])->name('admin.mitra.video');
});
