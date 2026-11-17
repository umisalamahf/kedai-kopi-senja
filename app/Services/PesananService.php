<?php

namespace App\Services;

use App\Exceptions\PesananDitolakException;
use App\Exceptions\StokTidakCukupException;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\User;
use App\Support\Biaya;
use Illuminate\Support\Facades\DB;

class PesananService
{
    // Urutan status yang diizinkan (tidak boleh loncat)
    private const URUTAN = ['Baru' => 'Diproses', 'Diproses' => 'Selesai'];

    /**
     * Membuat pesanan.
     * $data: nomor_meja, metode_pembayaran, item (daftar id_menu dan jumlah)
     * $pelanggan: diisi bila pesanan dari APK. $kasir: diisi bila dari web Kasir.
     */
    public function buat(array $data, ?User $pelanggan, ?User $kasir): Pesanan
    {
        $item = $this->gabungkanItem($data['item']);

        return DB::transaction(function () use ($data, $item, $pelanggan, $kasir) {

            // 1. Aturan: pelanggan hanya boleh punya satu pesanan berstatus Baru
            if ($pelanggan) {
                // Kunci baris pelanggan, supaya dua permintaan bersamaan antre
                User::whereKey($pelanggan->id)->lockForUpdate()->first();

                $adaBaru = Pesanan::where('id_pelanggan', $pelanggan->id)
                    ->where('status', 'Baru')->exists();

                if ($adaBaru) {
                    throw new PesananDitolakException(
                        'Anda masih memiliki pesanan berstatus Baru. Tunggu sampai diproses.', 409);
                }
            }

            // 2. Menu harus aktif dan punya resep
            $menu = Menu::with('resep')->whereIn('id_menu', array_keys($item))->get()->keyBy('id_menu');

            foreach ($item as $idMenu => $jumlah) {
                $m = $menu->get($idMenu);
                if (! $m || ! $m->aktif || $m->resep->isEmpty()) {
                    $nama = $m?->nama_menu ?? "#{$idMenu}";
                    throw new PesananDitolakException("Menu {$nama} tidak dapat dipesan.", 422);
                }
            }

            // 3. Kebutuhan bahan GABUNGAN seluruh item (satuan dasar)
            $kebutuhan = [];
            foreach ($item as $idMenu => $jumlah) {
                foreach ($menu[$idMenu]->resep as $r) {
                    $kebutuhan[$r->id_bahan] = ($kebutuhan[$r->id_bahan] ?? 0)
                        + (float) $r->takaran * $jumlah;
                }
            }
            ksort($kebutuhan);   // urut menurut id_bahan

            // 4. Kunci baris bahan, berurutan menurut id_bahan
            $bahan = Bahan::whereIn('id_bahan', array_keys($kebutuhan))
                ->orderBy('id_bahan')->lockForUpdate()->get()->keyBy('id_bahan');

            // 5. Tolak bila ada bahan yang kurang
            $kurang = [];
            foreach ($kebutuhan as $idBahan => $butuh) {
                $b = $bahan[$idBahan];
                if ($b->stokDasar() + 1e-9 < $butuh) {
                    $kurang[] = [
                        'bahan'      => $b->nama_bahan,
                        'dibutuhkan' => round($butuh, 3),
                        'tersedia'   => round($b->stokDasar(), 3),
                        'satuan'     => $b->satuanDasar(),
                    ];
                }
            }
            if ($kurang) {
                throw new StokTidakCukupException($kurang);
            }

            // 6. Hitung baris pesanan dan biaya. Harga dan HPP DISALIN saat ini.
            $baris = [];
            $subtotal = 0.0;
            foreach ($item as $idMenu => $jumlah) {
                $m = $menu[$idMenu];
                $sub = (float) $m->harga_jual * $jumlah;
                $subtotal += $sub;
                $baris[] = [
                    'id_menu'      => $idMenu,
                    'jumlah'       => $jumlah,
                    'harga_satuan' => $m->harga_jual,
                    'hpp_satuan'   => $m->hitungHpp(),
                    'subtotal'     => $sub,
                ];
            }
            $biaya = Biaya::hitung($subtotal);

            // 7. Simpan pesanan dan detail
            $pesanan = Pesanan::create([
                'id_pelanggan'      => $pelanggan?->id,
                'id_kasir'          => $kasir?->id,
                'nomor_meja'        => $data['nomor_meja'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'sumber_pesanan'    => $pelanggan ? 'APK' : 'Kasir',
                'subtotal'          => $biaya['subtotal'],
                'service_charge'    => $biaya['service'],
                'pajak'             => $biaya['pajak'],
                'biaya_tambahan'    => $biaya['biaya_tambahan'],
                'total_harga'       => $biaya['total'],
                'status'            => 'Baru',
                'tanggal'           => now(),
            ]);

            foreach ($baris as $b) {
                $pesanan->detail()->create($b);
            }

            // 8. Kurangi stok sebesar takaran x jumlah porsi
            foreach ($kebutuhan as $idBahan => $butuh) {
                $b = $bahan[$idBahan];
                $b->stok = round((float) $b->stok - $butuh / (float) $b->faktor_dasar, 3);
                $b->save();

                // Catat bahan yang terpakai (satuan dasar), supaya pembatalan mengembalikan
                // jumlah yang sama walau resep diubah setelah pesanan dibuat
                $pesanan->pemakaianBahan()->create(['id_bahan' => $idBahan, 'jumlah_dasar' => round($butuh, 3)]);
            }

            return $pesanan->load('detail.menu');
        });
    }

    // Menggabungkan menu yang sama: [[id_menu=>1,jumlah=>2],[id_menu=>1,jumlah=>1]] -> [1 => 3]
    private function gabungkanItem(array $item): array
    {
        $hasil = [];
        foreach ($item as $baris) {
            $id = (int) $baris['id_menu'];
            $hasil[$id] = ($hasil[$id] ?? 0) + (int) $baris['jumlah'];
        }

        return $hasil;
    }

    /**
     * Membatalkan pesanan. Hanya boleh saat status Baru. Stok kembali.
     * Pembatasan "hanya Kasir" dipasang di route (middleware peran:Kasir).
     */
    public function batalkan(Pesanan $pesanan): Pesanan
    {
        return DB::transaction(function () use ($pesanan) {

            // Kunci baris pesanan, lalu cek status TERBARU
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();

            if ($p->status !== 'Baru') {
                throw new PesananDitolakException(
                    'Pesanan hanya dapat dibatalkan saat berstatus Baru.', 422);
            }

            // Bahan yang kembali = yang tercatat terpakai saat pesanan dibuat
            // (bukan dari resep sekarang, karena resep bisa saja sudah diubah)
            $kembali = $p->pemakaianBahan()->pluck('jumlah_dasar', 'id_bahan')
                ->map(fn ($j) => (float) $j)->all();
            ksort($kembali);

            $bahan = Bahan::whereIn('id_bahan', array_keys($kembali))
                ->orderBy('id_bahan')->lockForUpdate()->get()->keyBy('id_bahan');

            foreach ($kembali as $idBahan => $jumlah) {
                $b = $bahan[$idBahan];
                $b->stok = round((float) $b->stok + $jumlah / (float) $b->faktor_dasar, 3);
                $b->save();
            }

            $p->status = 'Dibatalkan';
            $p->save();

            return $p;
        });
    }

    // Baru -> Diproses -> Selesai. Tidak boleh loncat atau mundur.
    public function ubahStatus(Pesanan $pesanan, string $statusBaru): Pesanan
    {
        return DB::transaction(function () use ($pesanan, $statusBaru) {
            $p = Pesanan::whereKey($pesanan->id_pesanan)->lockForUpdate()->firstOrFail();

            if ((self::URUTAN[$p->status] ?? null) !== $statusBaru) {
                throw new PesananDitolakException(
                    "Status tidak dapat diubah dari {$p->status} ke {$statusBaru}.", 422);
            }

            $p->status = $statusBaru;
            $p->save();

            return $p;
        });
    }
}