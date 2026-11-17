<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemakaianBahan extends Model
{
    protected $table = 'pemakaian_bahan';
    protected $primaryKey = 'id_pemakaian';
    protected $fillable = ['id_pesanan', 'id_bahan', 'jumlah_dasar'];
}