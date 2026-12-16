<?php

use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeminjamanController;
use Illuminate\Support\Facades\Route;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

Route::prefix('peminjaman')->controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'apiInner');
    Route::get('/left', 'apiLeft');
    Route::get('/relasi', 'apiRelasi');
    Route::get('/aktif', 'apiAktif');
    Route::get('/jumlah', 'apiJumlah');
});