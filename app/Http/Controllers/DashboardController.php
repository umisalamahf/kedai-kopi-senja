<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $awalHari = now()->startOfDay();

        // Pesanan hari ini yang tidak dibatalkan
        $hariIni = fn () => Pesanan::where('tanggal', '>=', $awalHari)->where('status', '<>', 'Dibatalkan');

        $penjualanHariIni = (float) $hariIni()->sum('subtotal');
        $jumlahPesanan    = $hariIni()->count();
        $menuAktif        = Menu::where('aktif', true)->count();
        $menipis          = Bahan::daftarMenipis()->orderBy('nama_bahan')->get();

        // Lima menu terlaris dalam 7 hari terakhir
        $terlaris = DB::table('detail_pesanan as d')
            ->join('pesanan as p', 'p.id_pesanan', '=', 'd.id_pesanan')
            ->join('menu as m', 'm.id_menu', '=', 'd.id_menu')
            ->where('p.tanggal', '>=', now()->subDays(6)->startOfDay())
            ->where('p.status', '<>', 'Dibatalkan')
            ->groupBy('m.id_menu', 'm.nama_menu')
            ->select('m.nama_menu', DB::raw('SUM(d.jumlah) as porsi'))
            ->orderByDesc('porsi')
            ->limit(5)
            ->get();

        return view('manajer.dashboard', compact(
            'penjualanHariIni', 'jumlahPesanan', 'menuAktif', 'menipis', 'terlaris'
        ));
    }
}
