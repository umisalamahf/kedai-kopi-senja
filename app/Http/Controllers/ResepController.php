<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ResepController extends Controller
{
    // Daftar menu beserta ringkasan resepnya
    public function index()
    {
        $menu = Menu::with('resep.bahan')->orderBy('nama_menu')->get();

        return view('resep.index', compact('menu'));
    }

    // Halaman atur resep satu menu
    public function edit(Menu $menu)
    {
        $menu->load('resep.bahan');

        // Diubah: menghapus filter where('aktif', true)
        $bahanTersedia = Bahan::whereNotIn('id_bahan', $menu->resep->pluck('id_bahan'))
            ->orderBy('nama_bahan')->get();

        return view('resep.edit', compact('menu', 'bahanTersedia'));
    }

    // Menambah satu bahan ke resep. Takaran dalam satuan dasar bahan (g, ml, atau pcs).
    public function store(Request $request, Menu $menu)
    {
        $data = $request->validate([
            // Diubah: menghapus ->where('aktif', true) pada Rule::exists
            'id_bahan' => ['required', Rule::exists('bahan', 'id_bahan'),
                Rule::unique('resep', 'id_bahan')->where('id_menu', $menu->id_menu)],
            'takaran'  => $this->aturanTakaran(),
        ], [
            'id_bahan.unique' => 'Bahan itu sudah ada di resep ini. Ubah takarannya saja.',
        ]);

        DB::transaction(function () use ($menu, $data) {
            $menu->resep()->create($data);
            $menu->perbaruiHppDanMargin();
        });

        return redirect()->route('resep.edit', $menu)->with('sukses', 'Bahan ditambahkan ke resep.');
    }

    public function update(Request $request, Menu $menu, Bahan $bahan)
    {
        $data = $request->validate(['takaran' => $this->aturanTakaran()]);

        DB::transaction(function () use ($menu, $bahan, $data) {
            $menu->resep()->where('id_bahan', $bahan->id_bahan)->firstOrFail()->update($data);
            $menu->perbaruiHppDanMargin();
        });

        return redirect()->route('resep.edit', $menu)->with('sukses', "Takaran {$bahan->nama_bahan} diperbarui.");
    }

    // Menu tanpa bahan berarti belum punya resep, sehingga tidak dapat dipesan
    public function destroy(Menu $menu, Bahan $bahan)
    {
        DB::transaction(function () use ($menu, $bahan) {
            $menu->resep()->where('id_bahan', $bahan->id_bahan)->delete();
            $menu->perbaruiHppDanMargin();
        });

        return redirect()->route('resep.edit', $menu)->with('sukses', "{$bahan->nama_bahan} dihapus dari resep.");
    }

    private function aturanTakaran(): array
    {
        return ['required', 'numeric', 'decimal:0,3', 'gt:0', 'max:9999999'];
    }
}