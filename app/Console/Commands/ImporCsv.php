<?php

namespace App\Console\Commands;

use App\Services\ImporDataAwal;
use Illuminate\Console\Command;

class ImporCsv extends Command
{
    protected $signature = 'kafe:impor-csv {folder=database/data/awal}';

    protected $description = 'Impor data awal klien (bahan, menu, resep) dari berkas CSV';

    public function handle(ImporDataAwal $impor): int
    {
        $l = $impor->jalankan(base_path($this->argument('folder')));

        $this->info("Bahan: {$l['bahan']}, Menu: {$l['menu']}, Resep: {$l['resep']}");

        foreach ($l['dicocokkan'] as $x) {
            $this->line("  dicocokkan: $x");
        }
        foreach ($l['dilewati'] as $x) {
            $this->warn("  dilewati: $x");
        }

        return self::SUCCESS;
    }
}