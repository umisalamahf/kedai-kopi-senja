<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StokMasuk extends Model
{
    protected $table = 'stok_masuk';
    protected $primaryKey = 'id_stok_masuk';
    protected $fillable = ['id_bahan', 'id_manajer', 'jumlah', 'tanggal'];
    protected $casts = ['tanggal' => 'date'];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }

    public function manajer()
    {
        return $this->belongsTo(User::class, 'id_manajer');
    }
}
