<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BahanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GantiPasswordController;

Route::get('/', fn () => redirect()->route('beranda'));

// --- Login dan logout ---
Route::get('/login', [LoginController::class, 'tampilkanForm'])
    ->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'masuk'])
    ->middleware('guest');
Route::post('/logout', [LoginController::class, 'keluar'])
    ->middleware('auth')->name('logout');

    
// --- Wajib ganti password ---
Route::middleware('auth')->group(function () {
    Route::get('/ganti-password', [GantiPasswordController::class, 'tampilkanForm'])->name('password.wajib');
    Route::post('/ganti-password', [GantiPasswordController::class, 'simpan'])->name('password.wajib.simpan');
});



// --- Halaman setelah login ---
Route::middleware('auth')->get('/beranda', function () {
    return auth()->user()->peran === 'Manajer'
        ? redirect()->route('bahan.index')
        : view('beranda');
})->name('beranda');

// --- Khusus Manajer ---
Route::middleware(['auth', 'peran:Manajer'])->group(function () {
    Route::resource('bahan', BahanController::class)->except('show');
});
