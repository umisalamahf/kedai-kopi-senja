<?php

namespace App\Services;

use App\Models\Bahan;
use App\Models\Menu;
use Illuminate\Support\Facades\DB;

class HargaBahanService
{
    public function __construct(private SupplierClient $supplier)
    {
    }

    /**
     * Memperbarui harga bahan dari Supplier, lalu menghitung ulang HPP dan margin.
     * Hasil: ['berhasil' => bool, 'pesan' => string, 'diperbarui_pada' => ?Carbon]
     */
    public function perbarui(): array
    {
        $data = $this->supplier->ambilHarga();

        if ($data === null) {
            return $this->hasilGagal('Layanan Supplier tidak dapat dihubungi.');
        }

        $jumlah = 0;

        DB::transaction(function () use ($data, &$jumlah) {
            foreach ($data as $baris) {
                // [KONFIRMASI] Ganti nama field sesuai dokumentasi hari 1
                $nama  = $baris['nama_bahan'] ?? null;
                $harga = $baris['harga'] ?? null;

                if (! $nama || ! is_numeric($harga) || $harga <= 0) {
                    continue; // data tidak valid dilewati
                }

                $bahan = Bahan::where('nama_bahan', trim($nama))->first();
                if (! $bahan) {
                    continue; // bahan yang tidak kita kenal diabaikan
                }

                // Supplier: harga per satuan dasar. Kita simpan per satuan asli.
                $bahan->update([
                    'harga_satuan'          => $harga * (float) $bahan->faktor_dasar,
                    'harga_diperbarui_pada' => now(),
                ]);
                $jumlah++;
            }

            foreach (Menu::all() as $menu) {
                $menu->perbaruiHppDanMargin();
            }
        });

        if ($jumlah === 0) {
            return $this->hasilGagal('Layanan Supplier menjawab, tetapi tidak ada harga yang dapat dipakai.');
        }

        return [
            'berhasil'        => true,
            'pesan'           => "Harga {$jumlah} bahan diperbarui dari Supplier.",
            'diperbarui_pada' => $this->tanggalTerakhir(),
        ];
    }

    // Kembalian saat gagal: harga TIDAK diubah, hanya melaporkan tanggal terakhir
    private function hasilGagal(string $alasan): array
    {
        $tanggal = $this->tanggalTerakhir();

        return [
            'berhasil'        => false,
            'pesan'           => $alasan . ' Memakai harga terakhir'
                                 . ($tanggal ? ' per ' . $tanggal->format('d/m/Y H:i') : '') . '.',
            'diperbarui_pada' => $tanggal,
        ];
    }

    // Tanggal pembaruan harga paling akhir di seluruh bahan
    public function tanggalTerakhir()
    {
        $nilai = Bahan::max('harga_diperbarui_pada');

        return $nilai ? \Illuminate\Support\Carbon::parse($nilai) : null;
    }

    // Mengubah harga satu bahan secara manual, lalu menghitung ulang HPP menu yang memakainya
    public function ubahManual(Bahan $bahan, float $harga)
    {
        return DB::transaction(function () use ($bahan, $harga) {
            $bahan->update(['harga_satuan' => $harga, 'harga_diperbarui_pada' => now()]);

            $menu = $bahan->menuTerdampak();
            foreach ($menu as $m) {
                $m->perbaruiHppDanMargin();
            }

            return $menu->fresh();   // menu dengan HPP baru
        });
    }
}