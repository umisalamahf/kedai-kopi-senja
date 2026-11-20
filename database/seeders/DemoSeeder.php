<?php

namespace Database\Seeders;

use App\Models\Bahan;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    /**
     * Menyiapkan keadaan awal demo dari seed_stok_demo.csv.
     * Nilainya absolut (bukan ditambah), jadi aman dijalankan berulang.
     * Tidak menghapus data hasil impor dan tidak membuat pesanan.
     */
    public function run(): void
    {
        $file = database_path('data/seeder/seed_stok_demo.csv');
        $h = fopen($file, 'r');
        fgetcsv($h, 0, ',', '"', '');   // lewati baris judul kolom

        while (($r = fgetcsv($h, 0, ',', '"', '')) !== false) {
            if ($r === [null]) {
                continue;
            }

            [$nama, $jumlah, $satuan] = $r;

            $bahan = Bahan::whereRaw('LOWER(TRIM(nama_bahan)) = ?', [mb_strtolower(trim($nama))])->first();
            if (! $bahan) {
                $this->command?->warn("Bahan {$nama} belum ada. Jalankan impor CSV dulu.");
                continue;
            }

            // Ubah ke satuan bahan itu (0,3 liter menjadi 300 ml, karena bahan sudah bersatuan dasar)
            $stok = (float) $jumlah * Bahan::FAKTOR[strtolower(trim($satuan))] / (float) $bahan->faktor_dasar;
            $bahan->update(['stok' => $stok]);
        }

        fclose($h);
    }
}