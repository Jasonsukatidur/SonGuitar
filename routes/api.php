<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GitarController;

Route::apiResource('gitars', GitarController::class);
Route::get('gitars/{gitar}/riwayat', [GitarController::class, 'riwayat']);
use App\Http\Controllers\TransaksiController;

Route::apiResource('transaksis', TransaksiController::class)->only(['index', 'store', 'show', 'destroy']);
