<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Services\HargaBahanService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahanController extends Controller
{
    public function index(HargaBahanService $layanan)
    {
        $bahan = Bahan::orderBy('nama_bahan')->paginate(10);
        $tanggalHarga = $layanan->tanggalTerakhir();

        return view('bahan.index', compact('bahan', 'tanggalHarga'));
    }

    public function create()
    {
        return view('bahan.form', ['bahan' => new Bahan()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $data['faktor_dasar'] = Bahan::FAKTOR[$data['satuan']];
        $data['stok'] = 0; // stok bertambah lewat Stok Masuk, bukan lewat form ini

        Bahan::create($data);

        return redirect()->route('bahan.index')->with('sukses', 'Bahan berhasil ditambahkan.');
    }

    // Memperbarui harga semua bahan dari layanan Supplier, lalu kembali ke halaman asal
    public function perbaruiHarga(HargaBahanService $layanan)
    {
        $hasil = $layanan->perbarui();

        return back()->with($hasil['berhasil'] ? 'sukses' : 'galat', $hasil['pesan']);
    }


    // Aturan input saat menambah bahan baru
    private function validasi(Request $request): array
    {
        // Rapikan nama: hapus spasi di awal/akhir dan spasi ganda.
        // Nama yang hanya beda huruf besar/kecil atau spasi dianggap sama (ditolak sebagai ganda).
        $request->merge([
            'nama_bahan' => preg_replace('/\s+/', ' ', trim((string) $request->input('nama_bahan'))),
        ]);

        return $request->validate([
            'nama_bahan'    => ['required', 'string', 'max:100', Rule::unique('bahan', 'nama_bahan')],
            'satuan'        => ['required', Rule::in(array_keys(Bahan::FAKTOR))],
            'batas_minimum' => ['required', 'numeric', 'min:0'],
            'harga_satuan'  => ['required', 'numeric', 'min:0'],
        ]);
    }
}
