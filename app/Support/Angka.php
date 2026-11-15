<?php

namespace App\Support;

class Angka
{
    // 2.500 -> "2.500", 0.300 -> "0,3", 4.5 -> "4,5"
    public static function format(float|string|null $nilai, int $desimal = 3): string
    {
        $teks = number_format((float) $nilai, $desimal, ',', '.');

        return str_contains($teks, ',') ? rtrim(rtrim($teks, '0'), ',') : $teks;
    }

    public static function rupiah(float|string|null $nilai): string
    {
        return 'Rp ' . number_format((float) $nilai, 0, ',', '.');
    }

    public static function persen(float $nilai): string
    {
        return number_format($nilai, 1, ',', '.') . '%';
    }
}
