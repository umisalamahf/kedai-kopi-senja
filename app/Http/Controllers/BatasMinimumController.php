<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use Illuminate\Http\Request;

class BatasMinimumController extends Controller
{
    public function index()
    {
        $bahan = Bahan::orderBy('nama_bahan')->get();

        return view('batas-minimum.index', compact('bahan'));
    }

    // Batas minimum dalam satuan dasar bahan itu (g, ml, atau pcs)
    public function update(Request $request, Bahan $bahan)
    {
        $data = $request->validate([
            'batas_minimum' => ['required', 'numeric', 'decimal:0,3', 'min:0', 'max:99999999'],
        ]);

        $bahan->update(['batas_minimum' => $data['batas_minimum']]);

        return redirect()->route('batas-minimum.index')
            ->with('sukses', "Batas minimum {$bahan->nama_bahan} diperbarui.");
    }
}
