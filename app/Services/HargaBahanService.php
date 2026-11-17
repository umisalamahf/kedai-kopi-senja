<?php

namespace App\Services;

use App\Models\Bahan;
use App\Models\Menu;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Throwable;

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
        $respons = $this->supplier->ambilHarga();

        if ($respons === null) {
            return $this->hasilGagal('Layanan Supplier tidak dapat dihubungi.');
        }

        $tanggal = $this->tanggalSupplier($respons['diperbarui'] ?? null);
        $jumlah  = 0;

        DB::transaction(function () use ($respons, $tanggal, &$jumlah) {
            foreach ($respons['data'] as $baris) {
                $kode   = trim((string) ($baris['kode'] ?? ''));
                $satuan = strtolower(trim((string) ($baris['satuan_dasar'] ?? '')));
                $harga  = $baris['harga_per_satuan'] ?? null;

                if ($kode === '' || ! is_numeric($harga) || $harga <= 0) {
                    continue;   // data tidak valid dilewati
                }

                // Dicocokkan lewat kode, bukan nama (nama di Supplier bisa beda ketik)
                $bahan = Bahan::where('kode', $kode)->first();

                // Bahan tidak dikenal, atau satuan dasar tidak sama: abaikan
                if (! $bahan || $satuan !== $bahan->satuanDasar()) {
                    continue;
                }

                // Supplier: harga per satuan dasar. Kita simpan per satuan asli bahan (mis. per liter).
                $bahan->update([
                    'harga_satuan'          => round((float) $harga * (float) $bahan->faktor_dasar, 2),
                    'harga_diperbarui_pada' => $tanggal,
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
            'pesan'           => "Harga {$jumlah} bahan diperbarui dari Supplier (per {$tanggal->format('d/m/Y')}).",
            'diperbarui_pada' => $tanggal,
        ];
    }

    // Kembalian saat gagal: harga TIDAK diubah, hanya melaporkan tanggal terakhir
    private function hasilGagal(string $alasan): array
    {
        $tanggal = $this->tanggalTerakhir();

        return [
            'berhasil'        => false,
            'pesan'           => $alasan . ' Memakai harga terakhir'
                                 . ($tanggal ? ' per ' . $tanggal->format('d/m/Y') : '') . '.',
            'diperbarui_pada' => $tanggal,
        ];
    }

    // Tanggal pembaruan harga paling akhir di seluruh bahan
    public function tanggalTerakhir(): ?Carbon
    {
        $nilai = Bahan::max('harga_diperbarui_pada');

        return $nilai ? Carbon::parse($nilai) : null;
    }

    // Tanggal dari Supplier; bila kosong atau rusak, pakai waktu sekarang
    private function tanggalSupplier(?string $nilai): Carbon
    {
        try {
            return $nilai ? Carbon::parse($nilai) : now();
        } catch (Throwable) {
            return now();
        }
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