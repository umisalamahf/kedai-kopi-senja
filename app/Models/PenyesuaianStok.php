<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyesuaianStok extends Model
{
    protected $table = 'penyesuaian_stok';
    protected $primaryKey = 'id_penyesuaian';
    protected $fillable = [
        'id_bahan', 'id_manajer', 'jenis',
        'stok_sebelum', 'stok_sesudah', 'selisih', 'alasan',
    ];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }

    public function manajer()
    {
        return $this->belongsTo(User::class, 'id_manajer');
    }
}