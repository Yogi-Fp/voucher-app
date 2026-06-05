<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

// Voucher (AJAX CRUD)
Route::prefix('vouchers')->name('vouchers.')->group(function () {
    Route::get('/',            [VoucherController::class, 'index'])->name('index');
    Route::post('/',           [VoucherController::class, 'store'])->name('store');
    Route::get('/search',      [VoucherController::class, 'search'])->name('search');
    Route::get('/{voucher}',   [VoucherController::class, 'show'])->name('show');
    Route::put('/{voucher}',   [VoucherController::class, 'update'])->name('update');
    Route::delete('/{voucher}',[VoucherController::class, 'destroy'])->name('destroy');
    Route::get('/{voucher}/harga', [VoucherController::class, 'getHarga'])->name('harga');
});

Route::prefix('products')->name('products.')->group(function () {
    Route::get('/',            [ProductController::class, 'index'])->name('index');
    Route::post('/',           [ProductController::class, 'store'])->name('store');
    Route::get('/{voucher}',   [ProductController::class, 'show'])->name('show');
    Route::put('/{voucher}',   [ProductController::class, 'update'])->name('update');
    Route::delete('/{voucher}',[ProductController::class, 'destroy'])->name('destroy');
});

// Penjualan (AJAX CRUD)
Route::prefix('penjualan')->name('penjualan.')->group(function () {
    Route::get('/',              [PenjualanController::class, 'index'])->name('index');
    Route::post('/',             [PenjualanController::class, 'store'])->name('store');
    Route::get('/{penjualan}',   [PenjualanController::class, 'show'])->name('show');
    Route::put('/{penjualan}',   [PenjualanController::class, 'update'])->name('update');
    Route::delete('/{penjualan}',[PenjualanController::class, 'destroy'])->name('destroy');
});

// Rekap Harian
Route::prefix('rekap')->name('rekap.')->group(function () {
    Route::get('/',             [RekapController::class, 'index'])->name('index');
    Route::get('/filter',       [RekapController::class, 'filter'])->name('filter');
    Route::get('/{tanggal}',    [RekapController::class, 'detail'])->name('detail');
    Route::delete('/{tanggal}', [RekapController::class, 'destroy'])->name('destroy');
});

// Laporan
Route::prefix('laporan')->name('laporan.')->group(function () {
    Route::get('/bulanan',  [LaporanController::class, 'bulanan'])->name('bulanan');
    Route::get('/tahunan',  [LaporanController::class, 'tahunan'])->name('tahunan');
});