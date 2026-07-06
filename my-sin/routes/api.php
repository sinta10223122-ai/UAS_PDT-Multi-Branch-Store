<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;
use App\Http\Controllers\Api\CabangController;
use App\Http\Controllers\Api\StokController;
use App\Http\Controllers\Api\TransaksiController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\UserController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::middleware([
    'auth:sanctum',
    'role:admin'
])->group(function () {

    Route::apiResource('users', UserController::class);
});


Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware([
    'auth:sanctum',
    'role:admin'
])->group(function () {

    Route::apiResource('barang', BarangController::class);

    Route::apiResource('cabang', CabangController::class);

    Route::prefix('sync')->group(function () {

        Route::post('/barang', [SyncController::class, 'syncBarang']);

        Route::post('/stok', [SyncController::class, 'syncStok']);

        Route::post('/transaksi', [SyncController::class, 'syncTransaksi']);

        Route::post('/users', [SyncController::class, 'syncUsers']);

        Route::post('/all', [SyncController::class, 'syncAll']);
    });
});

Route::middleware([
    'auth:sanctum',
    'role:admin,supervisor'
])->group(function () {

    Route::apiResource('stok', StokController::class)
        ->only(['index', 'show', 'store', 'update']);

    Route::prefix('laporan')->group(function () {

        Route::get('/', [LaporanController::class, 'index']);

        Route::get('/summary', [LaporanController::class, 'summary']);

        Route::get('/barang-terlaris', [LaporanController::class, 'barangTerlaris']);

        Route::get('/detail/{id}', [LaporanController::class, 'detail']);

        Route::get('/kasir', [LaporanController::class, 'laporanKasir']);

        Route::get('/today', [LaporanController::class, 'today']);

        Route::get('/monthly', [LaporanController::class, 'monthly']);

        Route::get('/semua', [LaporanController::class, 'laporanSemuaCabang']);
    });
});

Route::middleware([ 'auth:sanctum', 'role:kasir'])->group(function () {

    Route::apiResource('transaksi', TransaksiController::class);
});
