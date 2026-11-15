<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GantiPasswordController extends Controller
{
    public function tampilkanForm()
    {
        return view('auth.ganti-password');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password'    => $data['password'],   // otomatis di-hash oleh model
            'wajib_ganti' => false,
        ]);

        return redirect()->route('beranda')->with('sukses', 'Password berhasil diganti.');
    }
}