<?php

use App\Http\Controllers\PenjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);