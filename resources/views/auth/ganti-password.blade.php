<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wajib Ganti Password - Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-kopi-50 p-4 text-kopi-900 antialiased">
    <x-kartu judul="Wajib Ganti Password" class="w-full max-w-md">
        <form method="POST" action="{{ route('password.wajib.simpan') }}" class="space-y-4">
            @csrf

            <div class="rounded-lg border border-kopi-200 bg-kopi-50 px-4 py-3 text-sm">
                <p class="font-semibold">Anda masuk memakai password sementara.</p>
                <p class="text-kopi-600">Ganti dengan password baru untuk melanjutkan.</p>
            </div>

            <x-isian-password nama="password" label="Password Baru" placeholder="Minimal 8 karakter" />
            <x-isian-password nama="password_confirmation" label="Konfirmasi Password Baru" placeholder="Ulangi password baru" />

            <x-tombol type="submit" ukuran="besar" class="w-full">Simpan Password</x-tombol>
        </form>
    </x-kartu>
</body>
</html>