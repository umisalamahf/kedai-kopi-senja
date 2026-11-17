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

    // Login web khusus staf (Kasir dan Manajer): username + password.
    // Pelanggan login dengan nomor HP, tetapi lewat APK (REST API), bukan di sini.
    public function masuk(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $data['username'] = trim($data['username']);

        // Coba login. Password dibandingkan dengan hash di database.
        if (! Auth::attempt($data)) {
            return back()
                ->withErrors(['username' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        // Halaman web ini hanya untuk staf
        if (! in_array(Auth::user()->peran, ['Kasir', 'Manajer'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors(['username' => 'Akun ini tidak dapat masuk ke aplikasi web.'])
                ->onlyInput('username');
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
