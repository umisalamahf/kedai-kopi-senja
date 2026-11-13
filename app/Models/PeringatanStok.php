<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PeringatanStok extends Model
{
    protected $table = 'peringatan_stok';
    protected $primaryKey = 'id_peringatan';
    protected $fillable = ['id_bahan', 'pesan', 'tanggal'];
    protected $casts = ['tanggal' => 'date'];

    public function bahan()
    {
        return $this->belongsTo(Bahan::class, 'id_bahan', 'id_bahan');
    }
}
