<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Middleware\CekLogin;
use App\Http\Middleware\CekTipeUser;

/*
|--------------------------------------------------------------------------
| LOGIN (TANPA MIDDLEWARE)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'processLogin']);
Route::get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| DASHBOARD & TRANSAKSI (PROTECTED LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(CekLogin::class)->group(function () {

    // Dashboard
    Route::get('/', [TransaksiController::class, 'index']);

    // Transaksi
    Route::get('/transaksi/create', [TransaksiController::class, 'create']);
    Route::post('/transaksi', [TransaksiController::class, 'store']);
});

/*
|--------------------------------------------------------------------------
| LAPORAN VIP (PROTECTED VIP)
|--------------------------------------------------------------------------
*/
Route::get('/laporan', [LaporanController::class, 'index'])
    ->middleware(CekTipeUser::class);



Route::get('/laporan', [LaporanController::class, 'index'])
    ->middleware(CekTipeUser::class);

