<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bahan extends Model
{
    protected $table = 'bahan';
    protected $primaryKey = 'id_bahan';
    protected $fillable = [
        'kode', 'id_supplier', 'nama_bahan', 'satuan', 'faktor_dasar',
        'stok', 'batas_minimum', 'harga_satuan', 'harga_diperbarui_pada', 'aktif',
    ];
    protected $casts = [
        'stok' => 'decimal:3',
        'batas_minimum' => 'decimal:3',
        'faktor_dasar' => 'decimal:3',
        'harga_satuan' => 'decimal:2',
        'harga_diperbarui_pada' => 'datetime',
        'aktif' => 'boolean',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'id_supplier', 'id_supplier');
    }

    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_bahan', 'id_bahan');
    }

    public function stokMasuk()
    {
        return $this->hasMany(StokMasuk::class, 'id_bahan', 'id_bahan');
    }

    // Nama satuan dasar: g, ml, atau pcs
    public function satuanDasar(): string
    {
        return match (strtolower($this->satuan)) {
            'kg', 'g' => 'g',
            'liter', 'l', 'ml' => 'ml',
            default => 'pcs',
        };
    }

    // Stok dalam satuan dasar (0,3 liter -> 300 ml)
    public function stokDasar(): float
    {
        return (float) $this->stok * (float) $this->faktor_dasar;
    }

    // Harga per satuan dasar (Rp per kg -> Rp per g)
    public function hargaPerSatuanDasar(): float
    {
        return (float) $this->harga_satuan / (float) $this->faktor_dasar;
    }

    // Menipis: stok sama dengan atau kurang dari batas minimum (aturan soal)
    public function menipis(): bool
    {
        return $this->stokDasar() <= (float) $this->batas_minimum;
    }


        // Label satuan seperti di wireframe: liter -> L, g -> gr
    public function labelSatuan(?string $satuan = null): string
    {
        $satuan ??= $this->satuan;

        return match (strtolower($satuan)) {
            'liter' => 'L',
            'g'     => 'gr',
            default => $satuan,
        };
    }

    // Menu yang memakai bahan ini
    public function menuTerdampak()
    {
        return Menu::whereHas('resep', fn ($q) => $q->where('id_bahan', $this->id_bahan))->get();
    }
    

    // Bahan::daftarMenipis()->get() : bahan dengan stok sama dengan atau kurang dari batas minimum
    public function scopeDaftarMenipis($query)
    {
        return $query->whereRaw('stok * faktor_dasar <= batas_minimum');
    }

    public const FAKTOR = ['kg' => 1000, 'g' => 1, 'liter' => 1000, 'ml' => 1, 'pcs' => 1];

}