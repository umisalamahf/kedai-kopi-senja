<?php

use App\Http\Controllers\Auth\GantiPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BahanController;
use App\Http\Controllers\Kasir\PelangganController;
use App\Http\Controllers\Kasir\PesananController as KasirPesananController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StokMasukController;
use App\Http\Controllers\BatasMinimumController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ResepController;
use App\Http\Controllers\MarginController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Auth\UbahPasswordController;
use App\Http\Controllers\PenyesuaianStokController;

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

// --- Ganti password sendiri (Kasir dan Manajer) ---
Route::middleware(['auth', 'wajib.ganti'])->prefix('akun')->name('akun.')->group(function () {
    Route::get('/password', [UbahPasswordController::class, 'tampilkanForm'])->name('password');
    Route::post('/password', [UbahPasswordController::class, 'simpan'])->name('password.simpan');
});

// --- Halaman setelah login ---
Route::middleware(['auth', 'wajib.ganti'])->get('/beranda', function () {
    return redirect()->route(
        auth()->user()->peran === 'Manajer' ? 'laporan.index' : 'kasir.pesanan.index'
    );
})->name('beranda');

// --- Khusus Manajer ---
Route::middleware(['auth', 'wajib.ganti', 'peran:Manajer'])->group(function () {
    Route::post('/bahan/perbarui-harga', [BahanController::class, 'perbaruiHarga'])->name('bahan.perbarui-harga');

    Route::resource('bahan', BahanController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    

    Route::get('/stok', [StokMasukController::class, 'index'])->name('stok.index');
    Route::post('/stok', [StokMasukController::class, 'store'])->name('stok.store');

    Route::get('/penyesuaian-stok', [PenyesuaianStokController::class, 'index'])->name('penyesuaian.index');
    Route::post('/penyesuaian-stok', [PenyesuaianStokController::class, 'store'])->name('penyesuaian.store');

    Route::get('/batas-minimum', [BatasMinimumController::class, 'index'])->name('batas-minimum.index');
    Route::put('/batas-minimum/{bahan}', [BatasMinimumController::class, 'update'])->name('batas-minimum.update');

    Route::resource('menu', MenuController::class)->except(['show', 'destroy']);
    Route::patch('/menu/{menu}/status', [MenuController::class, 'ubahStatus'])->name('menu.status');

    Route::get('/resep', [ResepController::class, 'index'])->name('resep.index');
    Route::get('/resep/{menu}', [ResepController::class, 'edit'])->name('resep.edit');
    Route::post('/resep/{menu}', [ResepController::class, 'store'])->name('resep.store');
    Route::put('/resep/{menu}/{bahan}', [ResepController::class, 'update'])->name('resep.update');
    Route::delete('/resep/{menu}/{bahan}', [ResepController::class, 'destroy'])->name('resep.destroy');

    Route::get('/margin', [MarginController::class, 'index'])->name('margin.index');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

// --- Khusus Kasir ---
Route::middleware(['auth', 'wajib.ganti', 'peran:Kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/pesanan',                   [KasirPesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/baru',              [KasirPesananController::class, 'create'])->name('pesanan.create');
    Route::post('/pesanan',                  [KasirPesananController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan/{pesanan}',         [KasirPesananController::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{pesanan}/status', [KasirPesananController::class, 'ubahStatus'])->name('pesanan.status');
    Route::post('/pesanan/{pesanan}/batal',  [KasirPesananController::class, 'batalkan'])->name('pesanan.batal');

    Route::get('/pelanggan',                             [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::post('/pelanggan/{pelanggan}/reset-password', [PelangganController::class, 'resetPassword'])->name('pelanggan.reset-password');
});