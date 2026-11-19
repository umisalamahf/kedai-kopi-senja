<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    public const KATEGORI = ['Minuman', 'Makanan'];

    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    protected $fillable = ['kode', 'nama_menu', 'kategori', 'harga_jual', 'hpp', 'margin', 'aktif'];
    protected $casts = [
        'harga_jual' => 'decimal:2',
        'hpp' => 'decimal:2',
        'margin' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_menu', 'id_menu');
    }

    // Banyak-ke-banyak: menu <-> bahan lewat tabel penghubung "resep"
    public function bahan()
    {
        return $this->belongsToMany(Bahan::class, 'resep', 'id_menu', 'id_bahan')
                    ->withPivot('takaran');
    }

    // HPP = jumlah (takaran x harga bahan per satuan dasar)
    public function hitungHpp(): float
    {
        $total = 0.0;
        foreach ($this->resep()->with('bahan')->get() as $baris) {
            $total += (float) $baris->takaran * $baris->bahan->hargaPerSatuanDasar();
        }
        return round($total, 2);
    }

    // Menyimpan HPP dan margin terbaru ke tabel menu
    public function perbaruiHppDanMargin(): void
    {
        $hpp = $this->hitungHpp();
        $this->hpp = $hpp;
        $this->margin = round((float) $this->harga_jual - $hpp, 2);
        $this->save();
    }

    // Berapa porsi menu ini yang masih bisa dibuat dari stok sekarang
    public function porsiTersedia(): int
    {
        if (! $this->aktif) {
            return 0;
        }

        $resep = $this->resep()->with('bahan')->get();

        if ($resep->isEmpty()) {
            return 0;   // menu tanpa resep tidak bisa dipesan (aturan soal)
        }

        $terkecil = PHP_INT_MAX;
        foreach ($resep as $baris) {
            $takaran = (float) $baris->takaran;
            if ($takaran > 0) {
                $terkecil = min($terkecil, (int) floor(($baris->bahan->stokDasar() + 1e-9) / $takaran));
            }
        }

        return $terkecil === PHP_INT_MAX ? 0 : $terkecil;
    }

    // Menu "Habis": menu aktif yang sudah punya resep, tapi bahannya tidak cukup untuk 1 porsi.
    // Menu nonaktif dan menu tanpa resep punya status sendiri, jadi tidak disebut Habis.
    public function habis(): bool
    {
        return $this->aktif
            && $this->resep()->exists()
            && $this->porsiTersedia() <= 0;
    }

    // Margin dalam persen dari harga jual, satu desimal (75,8)
    public function marginPersen(): float
    {
        $harga = (float) $this->harga_jual;

        return $harga > 0 ? round(((float) $this->margin / $harga) * 100, 1) : 0.0;
    }
}