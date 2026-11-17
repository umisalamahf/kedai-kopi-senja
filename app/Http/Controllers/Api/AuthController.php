<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Pelanggan mendaftar sendiri dengan nomor HP dan password (minimal 8 karakter)
    public function daftar(Request $request): JsonResponse
    {
        // Spasi dan tanda hubung dibuang. Huruf TIDAK dibuang, supaya nomor berisi huruf ditolak.
        $request->merge(['nomor_hp' => $this->rapikanNomor((string) $request->input('nomor_hp'))]);

        $data = $request->validate([
            // Aturan format: hanya angka, diawali 08, total 10 sampai 13 digit
            'nomor_hp' => ['required', 'regex:/^08[0-9]{8,11}$/', 'unique:users,nomor_hp'],
            'password' => ['required', 'string', 'min:8', 'max:100'],
            'nama'     => ['nullable', 'string', 'max:100'],
        ], [
            'nomor_hp.regex'  => 'Nomor HP hanya boleh berisi angka, diawali 08, dan terdiri dari 10 sampai 13 digit.',
            'nomor_hp.unique' => 'Nomor HP sudah terdaftar.',
        ]);

        $user = User::create([
            'name'        => $data['nama'] ?? $data['nomor_hp'],   // nama boleh kosong
            'nomor_hp'    => $data['nomor_hp'],
            'password'    => $data['password'],                    // di-hash otomatis oleh model
            'peran'       => 'Pelanggan',
            'wajib_ganti' => false,
        ]);

        return $this->respons($user, 201);
    }

    // Pelanggan login dengan nomor HP dan password
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nomor_hp' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('nomor_hp', $this->rapikanNomor($data['nomor_hp']))
            ->where('peran', 'Pelanggan')
            ->first();

        // Pesan sama untuk nomor tidak ada dan password salah
        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json(['message' => 'Nomor HP atau password salah.'], 401);
        }

        return $this->respons($user, 200);
    }

    public function saya(Request $request): JsonResponse
    {
        return response()->json(['pengguna' => $this->dataPengguna($request->user())]);
    }

    // Boleh dipakai walau wajib_ganti masih true (justru untuk menggantinya)
    public function gantiPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'password_lama' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8', 'max:100', 'different:password_lama'],
        ]);

        $user = $request->user();

        if (! Hash::check($data['password_lama'], $user->password)) {
            return response()->json(['message' => 'Password lama salah.'], 422);
        }

        $user->update(['password' => $data['password_baru'], 'wajib_ganti' => false]);

        // Perangkat lain ikut keluar; token yang dipakai sekarang tetap berlaku
        $user->tokens()->where('id', '!=', $request->user()->currentAccessToken()->id)->delete();

        return response()->json(['message' => 'Password berhasil diganti.']);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Berhasil keluar.']);
    }

    private function respons(User $user, int $status): JsonResponse
    {
        return response()->json([
            'token'       => $user->createToken('apk')->plainTextToken,
            'wajib_ganti' => (bool) $user->wajib_ganti,   // true: APK harus menampilkan layar ganti password
            'pengguna'    => $this->dataPengguna($user),
        ], $status);
    }

    private function dataPengguna(User $user): array
    {
        return ['id' => $user->id, 'nama' => $user->name, 'nomor_hp' => $user->nomor_hp];
    }

    private function rapikanNomor(string $nomor): string
    {
        return preg_replace('/[\s\-]/', '', trim($nomor));
    }
}
