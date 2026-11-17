<?php

namespace App\Http\Controllers;

use App\Services\HargaBahanService;
use App\Support\RingkasanMargin;

class MarginController extends Controller
{
    public function index(HargaBahanService $layanan)
    {
        return view('margin.index', [
            'baris'        => RingkasanMargin::semuaMenu()->sortByDesc('margin')->values(),
            'tanggalHarga' => $layanan->tanggalTerakhir(),
        ]);
    }
}
