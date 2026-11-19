<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-kopi-50 text-kopi-900 antialiased">
<div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">

    {{-- Hiasan senja: matahari setengah tenggelam di balik garis cakrawala --}}
    <div class="pointer-events-none absolute -bottom-40 left-1/2 h-[34rem] w-[34rem] -translate-x-1/2 rounded-full bg-kopi-200" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-40 left-1/2 h-[24rem] w-[24rem] -translate-x-1/2 rounded-full bg-kopi-300" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-kopi-900" aria-hidden="true"></div>

    {{-- Kartu formulir --}}
    <form method="POST" action="{{ route('login') }}"
          class="relative z-10 w-full max-w-sm space-y-5 rounded-2xl border border-kopi-200 bg-white p-8 shadow-sm">
        @csrf

        <div class="text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-kopi-900 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-7 w-7" aria-hidden="true">
                    <path d="M10 2v2"/>
                    <path d="M14 2v2"/>
                    <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"/>
                    <path d="M6 2v2"/>
                </svg>
            </span>
            <h1 class="mt-4 text-2xl font-bold">Kedai Kopi Senja</h1>
            <p class="mt-1 text-sm text-kopi-600">Masuk dengan akun Kasir atau Manajer.</p>
        </div>

        <x-isian nama="username" label="Username" placeholder="Username" autocomplete="username" autofocus :galat="false" />
        <x-isian-password nama="password" label="Password" placeholder="Password" />

        @error('username')
            <p class="rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-sm text-red-800">{{ $message }}</p>
        @enderror

        <x-tombol type="submit" ukuran="besar" class="w-full">Masuk</x-tombol>
    </form>
</div>
</body>
</html>