<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $cari = trim((string) $request->query('q'));

        $pelanggan = User::where('peran', 'Pelanggan')
            ->when($cari !== '', fn ($q) => $q->where(function ($w) use ($cari) {
                $w->where('name', 'like', "%{$cari}%")->orWhere('nomor_hp', 'like', "%{$cari}%");
            }))
            ->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('kasir.pelanggan.index', compact('pelanggan', 'cari'));
    }

    public function resetPassword(User $pelanggan)
    {
        // Hanya akun Pelanggan yang boleh di-reset
        abort_unless($pelanggan->peran === 'Pelanggan', 404);

        $sementara = Str::random(8);   // acak 8 karakter (aturan soal)

        $pelanggan->update([
            'password'    => $sementara,
            'wajib_ganti' => true,
        ]);

        // TODO (setelah install:api di dokumen 08): aktifkan baris di bawah ini
        // supaya semua perangkat pelanggan yang sedang login ikut keluar.
        // $pelanggan->tokens()->delete();

        // Ditampilkan SEKALI di halaman berikutnya, tidak disimpan dalam bentuk asli
        return redirect()->route('kasir.pelanggan.index')->with('hasil_reset', [
            'nama'     => $pelanggan->name,
            'nomor_hp' => $pelanggan->nomor_hp,
            'password' => $sementara,
        ]);
    }
}