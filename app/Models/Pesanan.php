<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $fillable = [
        'id_pelanggan', 'id_kasir', 'nomor_meja', 'metode_pembayaran', 'sumber_pesanan',
        'subtotal', 'service_charge', 'pajak', 'biaya_tambahan', 'total_harga',
        'status', 'tanggal',
    ];
    protected $casts = ['tanggal' => 'datetime'];

    public function pelanggan()
    {
        return $this->belongsTo(User::class, 'id_pelanggan');
    }

    public function kasir()
    {
        return $this->belongsTo(User::class, 'id_kasir');
    }

    public function detail()
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }

    // Nomor tampilan: $pesanan->nomor  ->  "KKS-105"
    protected function nomor(): Attribute
    {
        return Attribute::get(fn () => 'KKS-' . $this->id_pesanan);
    }

    public function pemakaianBahan()
    {
        return $this->hasMany(PemakaianBahan::class, 'id_pesanan', 'id_pesanan');
    }
}