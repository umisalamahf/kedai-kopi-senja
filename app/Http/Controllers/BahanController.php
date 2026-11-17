<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Services\HargaBahanService;

class BahanController extends Controller
{
    public function index(HargaBahanService $layanan)
    {
        $bahan = Bahan::orderBy('nama_bahan')->paginate(10);
        $tanggalHarga = $layanan->tanggalTerakhir();

        return view('bahan.index', compact('bahan', 'tanggalHarga'));
    }

    public function perbaruiHarga(HargaBahanService $layanan)
    {
        $hasil = $layanan->perbarui();

        return back()->with($hasil['berhasil'] ? 'sukses' : 'galat', $hasil['pesan']);
    }

        // Bahan tidak dihapus; hanya diaktifkan atau dinonaktifkan
    public function ubahStatus(Bahan $bahan)
    {
        $bahan->update(['aktif' => ! $bahan->aktif]);

        return back()->with('sukses', $bahan->aktif
            ? "Bahan {$bahan->nama_bahan} diaktifkan."
            : "Bahan {$bahan->nama_bahan} dinonaktifkan. Bahan ini tidak muncul lagi di pilihan stok masuk dan resep baru.");
    }

    public function create()
    {
        return view('bahan.form', ['bahan' => new Bahan()]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request, null);

        $data['faktor_dasar'] = Bahan::FAKTOR[$data['satuan']];
        $data['stok'] = 0; // stok bertambah lewat Stok Masuk, bukan lewat form ini

        Bahan::create($data);

        return redirect()->route('bahan.index')->with('sukses', 'Bahan berhasil ditambahkan.');
    }

    public function edit(Bahan $bahan)
    {
        return view('bahan.form', compact('bahan'));
    }

    public function update(Request $request, Bahan $bahan)
    {
        $data = $this->validasi($request, $bahan);

        $bahan->update($data); // satuan dan stok tidak diubah di sini

        // Harga bahan bisa berubah lewat form ini, jadi HPP menu yang memakainya dihitung ulang
        foreach ($bahan->menuTerdampak() as $menu) {
            $menu->perbaruiHppDanMargin();
        }

        return redirect()->route('bahan.index')->with('sukses', 'Bahan berhasil diperbarui.');
    }

    public function destroy(Bahan $bahan)
    {
        if ($bahan->resep()->exists() || $bahan->stokMasuk()->exists()) {
            return back()->with('galat', 'Bahan masih dipakai resep atau punya riwayat stok masuk, jadi tidak dapat dihapus.');
        }

        $bahan->delete();

        return redirect()->route('bahan.index')->with('sukses', 'Bahan berhasil dihapus.');
    }

    // Aturan input. $bahan = null berarti sedang menambah bahan baru.
    private function validasi(Request $request, ?Bahan $bahan): array
    {
        // Rapikan nama: hapus spasi di awal/akhir dan spasi ganda
        $request->merge([
            'nama_bahan' => preg_replace('/\s+/', ' ', trim((string) $request->input('nama_bahan'))),
        ]);

        $aturan = [
            'nama_bahan'    => ['required', 'string', 'max:100',
                                Rule::unique('bahan', 'nama_bahan')->ignore($bahan?->id_bahan, 'id_bahan')],
            'batas_minimum' => ['required', 'numeric', 'min:0'],
            'harga_satuan'  => ['required', 'numeric', 'min:0'],
        ];

        // Satuan hanya boleh dipilih saat menambah. Mengubahnya setelah ada stok
        // membuat angka stok berubah arti.
        if ($bahan === null) {
            $aturan['satuan'] = ['required', Rule::in(array_keys(Bahan::FAKTOR))];
        }

        return $request->validate($aturan);
    }
}
