<?php

namespace App\Support;

use App\Models\Menu;
use Illuminate\Support\Collection;

class RingkasanMargin
{
    /**
     * HPP dan margin setiap menu, dihitung langsung dari resep dan harga bahan saat ini.
     * HPP = jumlah (takaran x harga bahan per satuan dasar). Margin = harga jual - HPP.
     * Dipakai halaman HPP & Margin dan halaman Laporan.
     */
    public static function semuaMenu(): Collection
    {
        return Menu::with('resep.bahan')->orderBy('nama_menu')->get()->map(function (Menu $m) {
            $hpp = 0.0;
            foreach ($m->resep as $r) {
                $hpp += (float) $r->takaran * $r->bahan->hargaPerSatuanDasar();
            }
            $hpp    = round($hpp, 2);
            $harga  = (float) $m->harga_jual;
            $margin = round($harga - $hpp, 2);

            return (object) [
                'nama'        => $m->nama_menu,
                'kategori'    => $m->kategori,
                'aktif'       => $m->aktif,
                'punya_resep' => $m->resep->isNotEmpty(),
                'harga'       => $harga,
                'hpp'         => $hpp,
                'margin'      => $margin,
                'persen'      => $harga > 0 ? round($margin / $harga * 100, 1) : 0.0,
            ];
        });
    }
}
