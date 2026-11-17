<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $menu = Menu::withCount('resep')->orderBy('nama_menu')->get();

        return view('menu.index', compact('menu'));
    }

    public function create()
    {
        return view('menu.form', ['menu' => new Menu(['kategori' => Menu::KATEGORI[0]])]);
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);
        $data['aktif'] = true;

        $menu = Menu::create($data);

        // Menu tanpa resep tidak dapat dipesan, jadi langsung arahkan ke pengisian resep
        return redirect()->route('resep.edit', $menu)
            ->with('sukses', "Menu {$menu->nama_menu} ditambahkan. Lengkapi resepnya agar bisa dipesan.");
    }

    public function edit(Menu $menu)
    {
        return view('menu.form', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($this->validasi($request));

        // Margin = harga jual - HPP, jadi dihitung ulang bila harga jual berubah.
        // Pesanan yang sudah tercatat tidak ikut berubah (harganya disalin saat pesanan dibuat).
        $menu->perbaruiHppDanMargin();

        return redirect()->route('menu.index')->with('sukses', "Menu {$menu->nama_menu} diperbarui.");
    }

    // Menu tidak dihapus; hanya diaktifkan atau dinonaktifkan
    public function ubahStatus(Menu $menu)
    {
        $menu->update(['aktif' => ! $menu->aktif]);

        return back()->with('sukses', $menu->aktif
            ? "Menu {$menu->nama_menu} diaktifkan."
            : "Menu {$menu->nama_menu} dinonaktifkan.");
    }

    private function validasi(Request $request): array
    {
        // Rapikan nama: hapus spasi di awal/akhir dan spasi ganda
        $request->merge([
            'nama_menu' => preg_replace('/\s+/', ' ', trim((string) $request->input('nama_menu'))),
        ]);

        return $request->validate([
            'nama_menu'  => ['required', 'string', 'max:100'],
            'kategori'   => ['required', Rule::in(Menu::KATEGORI)],
            'harga_jual' => ['required', 'numeric', 'decimal:0,2', 'min:1', 'max:99999999'],
        ]);
    }
}
