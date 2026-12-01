<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\ProduksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::get('/master', [MasterController::class, 'index'])->name('master.index');
        Route::post('/master/supplier', [MasterController::class, 'storeSupplier'])->name('master.supplier');
        Route::post('/master/bahan', [MasterController::class, 'storeBahan'])->name('master.bahan');
        Route::post('/master/produk', [MasterController::class, 'storeProduk'])->name('master.produk');

        Route::get('/penerimaan', [PenerimaanController::class, 'index'])->name('penerimaan.index');
        Route::post('/penerimaan', [PenerimaanController::class, 'store'])->name('penerimaan.store');
        Route::post('/penerimaan/kematian', [PenerimaanController::class, 'storeKematian'])->name('penerimaan.kematian');
    });

    Route::middleware('role:produksi')->group(function () {
        Route::get('/produksi', [ProduksiController::class, 'index'])->name('produksi.index');
        Route::post('/produksi', [ProduksiController::class, 'store'])->name('produksi.store');
        Route::post('/produksi/kondisi', [ProduksiController::class, 'storeKondisi'])->name('produksi.kondisi');
        Route::post('/produksi/ulang', [ProduksiController::class, 'storePengolahanUlang'])->name('produksi.ulang');
    });

    Route::middleware('role:owner,admin')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/csv', [LaporanController::class, 'exportCsv'])->name('laporan.csv');
    });
});
