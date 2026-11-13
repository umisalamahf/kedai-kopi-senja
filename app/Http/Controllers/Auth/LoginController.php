<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function tampilkanForm()
    {
        return view('auth.login');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'nomor_hp' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Coba login. Password dibandingkan dengan hash di database.
        if (! Auth::attempt($data)) {
            return back()
                ->withErrors(['nomor_hp' => 'Nomor HP atau password salah.'])
                ->onlyInput('nomor_hp');
        }

        // Halaman web ini hanya untuk staf
        if (! in_array(Auth::user()->peran, ['Kasir', 'Manajer'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['nomor_hp' => 'Akun ini tidak dapat masuk ke aplikasi web.'])
                ->onlyInput('nomor_hp');
        }

        // Ganti ID session setelah login (mencegah pencurian session)
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
