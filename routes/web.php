<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// --- Login dan logout (Kasir dan Manajer) ---
Route::get('/login', [LoginController::class, 'tampilkanForm'])
    ->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'masuk'])
    ->middleware('guest');
Route::post('/logout', [LoginController::class, 'keluar'])
    ->middleware('auth')->name('logout');

// --- Route tes sementara (hapus setelah dicoba) ---
Route::middleware(['auth', 'peran:Manajer'])->get('/tes-manajer', fn () => 'Halaman Manajer');
Route::middleware(['auth', 'peran:Kasir'])->get('/tes-kasir', fn () => 'Halaman Kasir');