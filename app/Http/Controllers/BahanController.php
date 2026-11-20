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

    // Menampilkan form ubah bahan (form yang sama dengan tambah bahan)
    public function edit(Bahan $bahan)
    {
        return view('bahan.form', compact('bahan'));
    }

    // Menyimpan perubahan: nama, batas minimum, dan harga. Satuan dan stok tidak diubah di sini.
    public function update(Request $request, Bahan $bahan)
    {
        $data = $this->validasi($request, $bahan);

        $bahan->update($data);

        return redirect()->route('bahan.index')->with('sukses', 'Bahan berhasil diperbarui.');
    }

    // Memperbarui harga semua bahan dari layanan Supplier, lalu kembali ke halaman asal
    public function perbaruiHarga(HargaBahanService $layanan)
    {
        $hasil = $layanan->perbarui();

        return back()->with($hasil['berhasil'] ? 'sukses' : 'galat', $hasil['pesan']);
    }

    // Aturan input. $bahan diisi saat mengubah, kosong saat menambah.
    private function validasi(Request $request, ?Bahan $bahan = null): array
    {
        // Rapikan nama: hapus spasi di awal/akhir dan spasi ganda.
        $request->merge([
            'nama_bahan' => preg_replace('/\s+/', ' ', trim((string) $request->input('nama_bahan'))),
        ]);

        $aturan = [
            'nama_bahan'    => [
                'required', 'string', 'max:100',
                function ($atribut, $nilai, $gagal) use ($bahan) {
                    // Bandingkan nama dalam huruf kecil tanpa spasi di pinggir
                    $sudahAda = Bahan::whereRaw('LOWER(TRIM(nama_bahan)) = ?', [mb_strtolower(trim($nilai))])
                        ->when($bahan, fn ($q) => $q->where('id_bahan', '!=', $bahan->id_bahan))
                        ->exists();

                    if ($sudahAda) {
                        $gagal('Nama bahan sudah dipakai.');
                    }
                },
            ],
            'batas_minimum' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:99999999'],
            'harga_satuan'  => ['required', 'numeric', 'min:0'],
        ];

        // Satuan hanya dipilih saat bahan baru dibuat (mengubahnya akan merusak stok)
        if (! $bahan) {
            $aturan['satuan'] = ['required', Rule::in(array_keys(Bahan::FAKTOR))];
        }

        return $request->validate($aturan);
    }
}