<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PesananController;
use Illuminate\Support\Facades\Route;

// Semua alamat di sini otomatis berawalan /api. Dipakai oleh APK (Pelanggan).

// Tanpa login. Dibatasi 10 percobaan per menit supaya sulit ditebak berulang-ulang.
Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:10,1');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Harus login (token) dan berperan Pelanggan. Pemeriksaan peran dilakukan di server.
Route::middleware(['auth:sanctum', 'peran:Pelanggan'])->group(function () {
    Route::get('/saya', [AuthController::class, 'saya']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Boleh dipakai walau password sementara belum diganti (justru untuk menggantinya)
    Route::post('/ganti-password', [AuthController::class, 'gantiPassword']);

    // Sisanya baru boleh dipakai setelah password sementara diganti
    Route::middleware('wajib.ganti')->group(function () {
        Route::get('/menu', [PesananController::class, 'menu']);
        Route::get('/pesanan', [PesananController::class, 'index']);
        Route::post('/pesanan', [PesananController::class, 'store']);
        Route::get('/pesanan/{id}', [PesananController::class, 'show'])->whereNumber('id');
    });
});