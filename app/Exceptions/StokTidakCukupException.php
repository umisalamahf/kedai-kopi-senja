<?php

namespace App\Exceptions;

use RuntimeException;

class StokTidakCukupException extends RuntimeException
{
    // $kurang: daftar bahan yang kurang (nama, dibutuhkan, tersedia, satuan)
    public function __construct(public array $kurang)
    {
        parent::__construct('Stok bahan tidak mencukupi.');
    }

    // Kalimat ringkas untuk ditampilkan ke pengguna
    public function ringkas(): string
    {
        return 'Stok bahan tidak cukup: ' . collect($this->kurang)
            ->map(fn ($k) => "{$k['bahan']} (butuh {$k['dibutuhkan']} {$k['satuan']}, tersedia {$k['tersedia']} {$k['satuan']})")
            ->implode('; ');
    }
}
