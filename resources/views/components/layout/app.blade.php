@props(['judul'])

@php
    $user = auth()->user();

    // [teks menu, nama route, pola nama route yang menandai menu ini aktif]
    $daftar = $user->peran === 'Manajer'
        ? [
            ['Dashboard',      'manajer.dashboard',      ['manajer.dashboard']],
            ['Kelola Bahan',   'bahan.index',            ['bahan.*']],
            ['Batas Minimum',  'batas-minimum.index',    ['batas-minimum.*']],
            ['Kelola Menu',    'menu.index',             ['menu.*']],
            ['Kelola Resep',   'resep.index',            ['resep.*']],
            ['Harga Bahan',    'harga-bahan.index',      ['harga-bahan.*']],
            ['Stok Masuk',     'stok.index',             ['stok.*']],
            ['HPP & Margin',   'margin.index',           ['margin.*']],
            ['Laporan',        'laporan.index',          ['laporan.*']],
            ['Ganti Password', 'akun.password',          ['akun.*']],
        ]
        : [
            ['Daftar Pesanan', 'kasir.pesanan.index',    ['kasir.pesanan.index', 'kasir.pesanan.show']],
            ['Buat Pesanan',   'kasir.pesanan.create',   ['kasir.pesanan.create']],
            ['Reset Password', 'kasir.pelanggan.index',  ['kasir.pelanggan.*']],
            ['Ganti Password', 'akun.password',          ['akun.*']],
        ];

    // Hanya tampilkan menu yang route-nya sudah ada
    $menu = collect($daftar)->filter(fn ($m) => Route::has($m[1]));

    $menipis = $user->peran === 'Manajer' ? \App\Models\Bahan::daftarMenipis()->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} - Kedai Kopi Senja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-kopi-50 text-kopi-900 antialiased">
<div class="flex min-h-screen flex-col md:flex-row">

    {{-- Sidebar --}}
    <aside class="flex w-full shrink-0 flex-col border-b border-kopi-200 bg-white md:w-60 md:border-b-0 md:border-r print:hidden">
        <div class="flex items-center gap-3 px-4 py-4">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-kopi-900 text-sm font-bold text-white">KS</span>
            <div>
                <p class="text-sm font-bold leading-tight">Kedai Kopi Senja</p>
                <p class="text-xs text-kopi-600">{{ $user->peran }}</p>
            </div>
        </div>

        <nav class="flex gap-1 overflow-x-auto px-3 pb-3 md:flex-col md:pb-0">
            @foreach ($menu as [$teks, $nama, $pola])
                @php $aktif = request()->routeIs(...$pola); @endphp
                <a href="{{ route($nama) }}"
                   class="flex items-center gap-3 whitespace-nowrap rounded-lg px-3 py-2 text-sm
                          {{ $aktif ? 'bg-kopi-900 font-semibold text-white' : 'text-kopi-900 hover:bg-kopi-100' }}">
                    <span class="h-4 w-4 shrink-0 rounded border {{ $aktif ? 'border-white' : 'border-kopi-700' }}"></span>
                    {{ $teks }}
                </a>
            @endforeach
        </nav>

        <div class="mt-auto hidden items-center gap-3 border-t border-kopi-100 px-4 py-4 md:flex">
            <span class="h-9 w-9 shrink-0 rounded-full border border-kopi-300 bg-kopi-100"></span>
            <div class="min-w-0">
                <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                <p class="truncate text-xs text-kopi-600">{{ $user->username ?? $user->nomor_hp }}</p>
            </div>
        </div>
    </aside>

    {{-- Bagian kanan: bar atas dan isi --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between border-b border-kopi-200 bg-white px-6 py-4 print:hidden">
            <h1 class="text-xl font-bold">{{ $judul }}</h1>

            <div class="flex items-center gap-3">
                @if ($user->peran === 'Manajer')
                    <a href="{{ Route::has('stok.index') ? route('stok.index') : '#' }}"
                       class="relative flex h-9 w-9 items-center justify-center rounded-lg border border-kopi-900"
                       title="Bahan menipis">
                        <span class="h-3 w-3 rounded-sm border border-kopi-900"></span>
                        @if ($menipis > 0)
                            <span class="absolute -right-2 -top-2 flex h-5 min-w-5 items-center justify-center rounded-full bg-kopi-900 px-1 text-xs font-bold text-white">{{ $menipis }}</span>
                        @endif
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-tombol varian="garis" type="submit">Logout</x-tombol>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6">
            @if (session('sukses'))
                <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-green-800 print:hidden">{{ session('sukses') }}</div>
            @endif
            @if (session('galat'))
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-red-800 print:hidden">{{ session('galat') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-red-800 print:hidden">
                    @foreach ($errors->all() as $galat) <p>{{ $galat }}</p> @endforeach
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>
