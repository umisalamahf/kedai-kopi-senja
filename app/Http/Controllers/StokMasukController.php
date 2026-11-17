<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StokMasukController extends Controller
{
    // Halaman "Stok & Menipis": form stok masuk, daftar bahan menipis, riwayat
    public function index()
    {
        return view('stok.index', [
            'semuaBahan' => Bahan::where('aktif', true)->orderBy('nama_bahan')->get(),
            'menipis'    => Bahan::daftarMenipis()->orderBy('nama_bahan')->get(),
            'riwayat'    => StokMasuk::with(['bahan', 'manajer'])
                ->latest('tanggal')->latest('id_stok_masuk')->paginate(10),
        ]);
    }

    // Mencatat pembelian bahan (tanggal, bahan, jumlah); stok bertambah
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal'  => ['required', 'date', 'before_or_equal:today'],
            'id_bahan' => ['required', Rule::exists('bahan', 'id_bahan')->where('aktif', true)],
            'jumlah'   => ['required', 'numeric', 'decimal:0,3', 'gt:0', 'max:9999999'],
        ]);

        $jumlah = round((float) $data['jumlah'], 3);

        $bahan = DB::transaction(function () use ($data, $jumlah, $request) {
            // Kunci baris bahan supaya dua pencatatan bersamaan tidak saling menimpa
            $bahan = Bahan::whereKey($data['id_bahan'])->lockForUpdate()->firstOrFail();

            StokMasuk::create([
                'id_bahan'   => $bahan->id_bahan,
                'id_manajer' => $request->user()->id,
                'jumlah'     => $jumlah,          // dalam satuan asli bahan (mis. liter, kg)
                'tanggal'    => $data['tanggal'],
            ]);

            $bahan->increment('stok', $jumlah);   // stok juga dalam satuan asli bahan

            return $bahan;
        });

        return redirect()->route('stok.index')
            ->with('sukses', "Stok {$bahan->nama_bahan} bertambah {$jumlah} {$bahan->satuan}.");
    }
}
