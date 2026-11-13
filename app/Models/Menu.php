<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'menu';
    protected $primaryKey = 'id_menu';
    protected $fillable = ['nama_menu', 'harga_jual', 'hpp', 'margin', 'aktif'];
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
}
