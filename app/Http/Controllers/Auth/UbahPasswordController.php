<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

// Kasir dan Manajer mengganti password sendiri kapan saja (bukan karena wajib ganti).
class UbahPasswordController extends Controller
{
    public function tampilkanForm()
    {
        return view('akun.password');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password'      => ['required', 'string', 'min:8', 'max:100', 'confirmed', 'different:password_lama'],
        ], [
            'password.min'       => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password.different' => 'Password baru harus berbeda dari password lama.',
        ]);

        $user = $request->user();

        // Password lama harus benar, supaya orang lain yang memakai komputer yang sedang login
        // tidak bisa mengganti password begitu saja
        if (! Hash::check($data['password_lama'], $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }

        $user->update(['password' => $data['password']]);   // di-hash otomatis oleh model

        return back()->with('sukses', 'Password berhasil diganti.');
    }
}
