<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Kedai Kopi Senja')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-amber-50 text-gray-800">
    <header class="bg-amber-900 text-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3">
            <a href="{{ route('beranda') }}" class="text-lg font-semibold">Kedai Kopi Senja</a>

            <nav class="flex items-center gap-4 text-sm">
                @if (auth()->user()->peran === 'Manajer')
                    <a href="{{ route('bahan.index') }}" class="hover:underline">Bahan</a>
                @endif

                <span class="opacity-75">{{ auth()->user()->name }} ({{ auth()->user()->peran }})</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="rounded bg-amber-700 px-3 py-1 hover:bg-amber-600">Keluar</button>
                </form>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-6">
        @if (session('sukses'))
            <div class="mb-4 rounded bg-green-100 px-4 py-2 text-green-800">{{ session('sukses') }}</div>
        @endif
        @if (session('galat'))
            <div class="mb-4 rounded bg-red-100 px-4 py-2 text-red-800">{{ session('galat') }}</div>
        @endif

        @yield('isi')
    </main>
</body>
</html>
