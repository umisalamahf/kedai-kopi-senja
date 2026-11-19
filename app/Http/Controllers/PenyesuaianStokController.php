<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\PenyesuaianStok;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PenyesuaianStokController extends Controller
{
    // Form penyesuaian dan riwayatnya
    public function index()
    {
        return view('penyesuaian.index', [
            'semuaBahan' => Bahan::orderBy('nama_bahan')->get(),
            'riwayat'    => PenyesuaianStok::with(['bahan', 'manajer'])
                ->latest()->latest('id_penyesuaian')->paginate(10),
        ]);
    }

    // Menyimpan penyesuaian stok: bahan rusak (stok dikurangi) atau opname (stok diganti hasil hitung fisik)
    public function store(Request $request)
    {
        // Rapikan alasan: hapus spasi di awal dan akhir
        $request->merge(['alasan' => trim((string) $request->input('alasan'))]);

        $data = $request->validate([
            'id_bahan' => ['required', Rule::exists('bahan', 'id_bahan')],
            'jenis'    => ['required', Rule::in(['Rusak', 'Opname'])],
            // Rusak harus lebih dari 0; Opname boleh 0 (stok fisik habis)
            'jumlah'   => ['required', 'numeric', 'decimal:0,3', 'max:9999999',
                           Rule::when($request->input('jenis') === 'Rusak', ['gt:0'], ['min:0'])],
            'alasan'   => ['required', 'string', 'min:3', 'max:255'],
        ]);

        $jumlah = round((float) $data['jumlah'], 3);

        [$bahan, $sebelum, $sesudah] = DB::transaction(function () use ($data, $jumlah, $request) {
            // Kunci baris bahan supaya dua pencatatan bersamaan tidak saling menimpa
            $bahan = Bahan::whereKey($data['id_bahan'])->lockForUpdate()->firstOrFail();
            $sebelum = round((float) $bahan->stok, 3);

            if ($data['jenis'] === 'Rusak') {
                if ($jumlah > $sebelum) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Jumlah rusak melebihi stok yang ada (' . $this->format($sebelum) . ' ' . $bahan->satuan . ').',
                    ]);
                }
                $sesudah = round($sebelum - $jumlah, 3);
            } else {
                $sesudah = $jumlah;   // Opname: stok diganti dengan hasil hitung fisik
            }

            $bahan->update(['stok' => $sesudah]);

            PenyesuaianStok::create([
                'id_bahan'     => $bahan->id_bahan,
                'id_manajer'   => $request->user()->id,
                'jenis'        => $data['jenis'],
                'stok_sebelum' => $sebelum,
                'stok_sesudah' => $sesudah,
                'selisih'      => round($sesudah - $sebelum, 3),
                'alasan'       => $data['alasan'],
            ]);

            return [$bahan, $sebelum, $sesudah];
        });

        return redirect()->route('penyesuaian.index')->with('sukses',
            "Stok {$bahan->nama_bahan} disesuaikan dari {$this->format($sebelum)} menjadi {$this->format($sesudah)} {$bahan->satuan}.");
    }

    // 0.300 menjadi "0,3"; 20.000 menjadi "20"
    private function format(float $angka): string
    {
        return rtrim(rtrim(number_format($angka, 3, ',', '.'), '0'), ',');
    }
}