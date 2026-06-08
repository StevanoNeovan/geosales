<?php

use App\Http\Controllers\KunjunganController;
use App\Http\Controllers\TokoController;
use Illuminate\Support\Facades\Route;

// Redirect root ke kunjungan toko
Route::get('/', fn() => redirect()->route('kunjungan.index'));

// ─── Toko ─────────────────────────────────────────────────────────────────────
Route::prefix('toko')->name('toko.')->group(function () {
    Route::get('/',                       [TokoController::class, 'index'])          ->name('index');
    Route::post('/',                      [TokoController::class, 'store'])          ->name('store');
    Route::patch('/{barcode}/titik-awal', [TokoController::class, 'updateTitikAwal'])->name('titik-awal');
    Route::delete('/{barcode}',           [TokoController::class, 'destroy'])        ->name('destroy');
    Route::get('/{barcode}/cetak',        [TokoController::class, 'cetakBarcode'])   ->name('cetak-barcode');
});

// ─── Kunjungan Toko ───────────────────────────────────────────────────────────
Route::prefix('kunjungan')->name('kunjungan.')->group(function () {
    Route::get('/',            [KunjunganController::class, 'index'])    ->name('index');
    Route::get('/riwayat',     [KunjunganController::class, 'riwayat'])  ->name('riwayat');
    Route::post('/verifikasi', [KunjunganController::class, 'verifikasi'])->name('verifikasi');
});

// ─── API (AJAX) ───────────────────────────────────────────────────────────────
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/toko/{barcode}', [TokoController::class, 'apiGetByBarcode'])->name('toko.barcode');
});
