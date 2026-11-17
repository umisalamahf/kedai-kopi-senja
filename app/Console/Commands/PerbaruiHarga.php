<?php

namespace App\Console\Commands;

use App\Services\HargaBahanService;
use Illuminate\Console\Command;

class PerbaruiHarga extends Command
{
    protected $signature = 'kafe:perbarui-harga';

    protected $description = 'Perbarui harga bahan dari layanan Supplier';

    public function handle(HargaBahanService $layanan): int
    {
        $hasil = $layanan->perbarui();

        $hasil['berhasil'] ? $this->info($hasil['pesan']) : $this->warn($hasil['pesan']);

        return self::SUCCESS;   // gagal menghubungi Supplier bukan kesalahan program
    }
}