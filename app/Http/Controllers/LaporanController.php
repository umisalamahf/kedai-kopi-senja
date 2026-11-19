<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Pesanan;
use App\Support\RingkasanMargin;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'dari'   => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        // Bawaan: awal bulan ini sampai hari ini
        $dari   = Carbon::parse($data['dari'] ?? now()->startOfMonth());
        $sampai = Carbon::parse($data['sampai'] ?? now());

        // Penjualan per menu. Memakai angka yang disalin saat transaksi (detail_pesanan),
        // jadi perubahan harga jual sesudahnya tidak mengubah laporan. Pesanan batal tidak dihitung.
        $penjualan = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'd.id_pesanan')
            ->join('menu as m', 'm.id_menu', '=', 'd.id_menu')
            ->where('p.status', '<>', 'Dibatalkan')
            ->whereBetween('p.tanggal', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->groupBy('m.id_menu', 'm.nama_menu')
            ->select('m.nama_menu', DB::raw('SUM(d.jumlah) as porsi'), DB::raw('SUM(d.subtotal) as penjualan'))
            ->orderByDesc('porsi')
            ->get();

        // Jam ramai (opsional O4): jumlah pesanan per jam pada periode yang sama.
        // Jam diambil dari waktu pesanan dibuat. Pesanan yang dibatalkan tidak dihitung.
        $jamRamai = Pesanan::where('status', '<>', 'Dibatalkan')
            ->whereBetween('tanggal', [$dari->copy()->startOfDay(), $sampai->copy()->endOfDay()])
            ->get(['tanggal'])
            ->countBy(fn ($pesanan) => $pesanan->tanggal->format('H'))   // "08", "14", ...
            ->sortKeys();                                                // urut dari jam terkecil

        return view('laporan.index', [
            'dari'      => $dari,
            'sampai'    => $sampai,
            'penjualan' => $penjualan,
            'jamRamai'  => $jamRamai,
            'menipis'   => Bahan::daftarMenipis()->orderBy('nama_bahan')->get(),
            'margin'    => RingkasanMargin::semuaMenu()->sortByDesc('margin')->values(),
        ]);
    }
}