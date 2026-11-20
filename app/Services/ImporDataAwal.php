<?php

namespace App\Services;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;

class ImporDataAwal
{
    public array $laporan = [
        'bahan' => 0, 'menu' => 0, 'resep' => 0,
        'dicocokkan' => [], 'dilewati' => [],
    ];

    public function jalankan(string $folder): array
    {
        DB::transaction(function () use ($folder) {
            $this->imporBahan($folder . '/bahan.csv');
            $this->imporMenu($folder . '/menu.csv');
            $this->imporResep($folder . '/resep.csv');

            // Hitung HPP dan margin semua menu dari resep dan harga bahan
            Menu::all()->each->perbaruiHppDanMargin();
        });

        return $this->laporan;
    }

    private function imporBahan(string $file): void
    {
        foreach ($this->baca($file) as $r) {
            $nama   = $this->rapikan($r['nama_bahan']);
            $satuan = strtolower(trim($r['satuan']));

            if ($nama === '' || ! isset(Bahan::FAKTOR[$satuan])) {
                $this->laporan['dilewati'][] = "bahan: {$r['nama_bahan']} (nama atau satuan tidak valid)";
                continue;
            }

            // Nama yang hanya beda huruf besar/kecil atau spasi tepi dianggap sama
            $bahan = Bahan::whereRaw('LOWER(TRIM(nama_bahan)) = ?', [mb_strtolower($nama)])->first() ?? new Bahan;
            $baru  = ! $bahan->exists;

            // Normalisasi satuan: kg menjadi g dan liter menjadi ml (dikali 1000); g, ml, pcs tetap
            $faktor      = Bahan::FAKTOR[$satuan];
            $satuanDasar = ['kg' => 'g', 'g' => 'g', 'liter' => 'ml', 'ml' => 'ml', 'pcs' => 'pcs'][$satuan];

            $bahan->fill([
                'kode'                  => $r['kode'],
                'nama_bahan'            => $nama,
                'satuan'                => $satuanDasar,
                'faktor_dasar'          => 1,   // setelah dinormalkan, satuan bahan sudah satuan dasar
                'harga_satuan'          => (float) $r['harga_per_satuan'] / $faktor,   // Rp per kg menjadi Rp per g
                'harga_diperbarui_pada' => now(),
            ]);

            if ($baru) {
                // Impor ulang tidak boleh mereset stok yang sudah berjalan
                $bahan->stok          = (float) $r['stok_awal'] * $faktor;   // 5 kg menjadi 5000 g
                $bahan->batas_minimum = 0;   // aturan soal: batas minimum awal 0
            }

            $bahan->save();
            $this->laporan['bahan']++;
        }
    }

    private function imporMenu(string $file): void
    {
        foreach ($this->baca($file) as $r) {
            if (! in_array($r['kategori'], Menu::KATEGORI, true) || ! is_numeric($r['harga_jual'])) {
                $this->laporan['dilewati'][] = "menu: {$r['nama_menu']} (kategori atau harga tidak valid)";
                continue;
            }

            Menu::updateOrCreate(['kode' => $r['kode']], [
                'nama_menu'  => $this->rapikan($r['nama_menu']),
                'kategori'   => $r['kategori'],
                'harga_jual' => $r['harga_jual'],
            ]);
            $this->laporan['menu']++;
        }
    }

    private function imporResep(string $file): void
    {
        $semuaBahan = Bahan::all();

        foreach ($this->baca($file) as $r) {
            $menu   = Menu::where('kode', $r['kode_menu'])->first();
            $bahan  = $this->cocokkan($r['nama_bahan'], $semuaBahan);
            $satuan = strtolower(trim($r['satuan']));

            if (! $menu || ! $bahan || ! isset(Bahan::FAKTOR[$satuan])) {
                $this->laporan['dilewati'][] = "resep {$r['kode_menu']}: {$r['nama_bahan']} (bahan tidak dikenal)";
                continue;
            }

            // Catat bila nama di resep berbeda dengan nama bahan hasil pencocokan
            if (mb_strtolower($bahan->nama_bahan) !== mb_strtolower($this->rapikan($r['nama_bahan']))) {
                $this->laporan['dicocokkan'][] = "{$r['nama_bahan']} -> {$bahan->nama_bahan}";
            }

            Resep::updateOrCreate(
                ['id_menu' => $menu->id_menu, 'id_bahan' => $bahan->id_bahan],
                ['takaran' => (float) $r['takaran'] * Bahan::FAKTOR[$satuan]]   // disimpan dalam satuan dasar
            );
            $this->laporan['resep']++;
        }
    }

    // Cocok persis (setelah dirapikan), atau kemiripan terdekat yang unik dan cukup dekat
    private function cocokkan(string $nama, $semuaBahan): ?Bahan
    {
        $kunci = mb_strtolower($this->rapikan($nama));

        foreach ($semuaBahan as $b) {
            if (mb_strtolower($b->nama_bahan) === $kunci) {
                return $b;
            }
        }

        $terbaik = null;
        $jarak   = PHP_INT_MAX;
        $seri    = false;

        foreach ($semuaBahan as $b) {
            $j = levenshtein($kunci, mb_strtolower($b->nama_bahan));
            if ($j < $jarak) {
                $jarak = $j; $terbaik = $b; $seri = false;
            } elseif ($j === $jarak) {
                $seri = true;
            }
        }

        $batas = max(1, (int) floor(strlen($kunci) * 0.15));   // toleransi 15% panjang nama

        return (! $seri && $jarak <= $batas) ? $terbaik : null;
    }

    private function rapikan(string $teks): string
    {
        return trim(preg_replace('/\s+/', ' ', $teks));
    }

    // Membaca CSV baris demi baris sebagai array berkunci nama kolom
    private function baca(string $file): \Generator
    {
        $h = fopen($file, 'r');
        $kolom = array_map(fn ($k) => trim($k, "\xEF\xBB\xBF \t\r\n"), fgetcsv($h, 0, ',', '"', ''));

        while (($baris = fgetcsv($h, 0, ',', '"', '')) !== false) {
            if ($baris === [null]) {
                continue;   // baris kosong
            }
            yield array_combine($kolom, array_pad($baris, count($kolom), ''));
        }

        fclose($h);
    }
}