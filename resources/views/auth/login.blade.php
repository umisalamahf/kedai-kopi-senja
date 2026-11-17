<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-kopi-900 antialiased">
<div class="flex min-h-screen">

    {{-- Panel merek (disembunyikan di layar kecil) --}}
    <div class="hidden w-1/2 flex-col justify-between bg-kopi-900 p-12 text-white md:flex">
        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-white text-sm font-bold text-kopi-900">KS</span>
        <div>
            <h1 class="text-4xl font-bold">Kedai Kopi Senja</h1>
            <p class="mt-2 text-kopi-200">Sistem pemesanan dan pengelolaan kedai</p>
        </div>
        <span></span>
    </div>

    {{-- Formulir --}}
    <div class="flex w-full items-center justify-center p-8 md:w-1/2">
        <form method="POST" action="{{ route('login') }}" class="w-full max-w-md space-y-5">
            @csrf

            <div>
                <h2 class="text-3xl font-bold">Masuk</h2>
                <p class="mt-1 text-sm text-kopi-600">Gunakan akun Kasir atau Manajer.</p>
            </div>

            <x-isian nama="username" label="Username" placeholder="Username" autocomplete="username" autofocus :galat="false" />
            <x-isian-password nama="password" label="Password" placeholder="Password" />

            <x-tombol type="submit" ukuran="besar" class="w-full">Masuk</x-tombol>

            <div class="rounded-lg border border-kopi-200 bg-kopi-50 px-4 py-3 text-sm">
                <p class="font-semibold">Lupa password?</p>
                <p class="text-kopi-600">Pelanggan: minta reset ke Kasir.</p>
            </div>

            @error('username')
                <p class="text-sm text-red-700">{{ $message }}</p>
            @enderror
        </form>
    </div>
</div>
</body>
</html>
