@props(['judul'])

@php
    $user = auth()->user();

    // [teks menu, nama route, pola nama route yang menandai menu aktif, nama ikon]
    $daftar = $user->peran === 'Manajer'
        ? [
            ['Kelola Bahan',   'bahan.index',         ['bahan.*'],         'archive'],
            ['Batas Minimum',  'batas-minimum.index', ['batas-minimum.*'], 'sliders'],
            ['Kelola Menu',    'menu.index',          ['menu.*'],          'book-open'],
            ['Kelola Resep',   'resep.index',         ['resep.*'],         'clipboard-list'],
            ['Stok Masuk',     'stok.index',          ['stok.*'],          'download'],
            ['Penyesuaian Stok', 'penyesuaian.index', ['penyesuaian.*'], 'square-pen'],
            ['HPP & Margin',   'margin.index',        ['margin.*'],        'calculator'],
            ['Laporan',        'laporan.index',       ['laporan.*'],       'chart'],
            ['Ganti Password', 'akun.password',       ['akun.*'],          'key'],
        ]
        : [
            ['Daftar Pesanan', 'kasir.pesanan.index',   ['kasir.pesanan.index', 'kasir.pesanan.show'], 'list-checks'],
            ['Buat Pesanan',   'kasir.pesanan.create',  ['kasir.pesanan.create'],                      'circle-plus'],
            ['Reset Password', 'kasir.pelanggan.index', ['kasir.pelanggan.*'],                         'users'],
            ['Ganti Password', 'akun.password',         ['akun.*'],                                    'key'],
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

    {{-- Sidebar: panel bata melayang, dengan matahari senja di dasarnya --}}
    <aside class="flex w-full shrink-0 flex-col overflow-hidden bg-kopi-900 text-kopi-100
                  md:sticky md:top-3 md:m-3 md:h-[calc(100vh-1.5rem)] md:w-60 md:rounded-2xl">
        <div class="flex items-center gap-3 px-4 py-5">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-kopi-50 text-kopi-900">
                <x-ikon nama="coffee" class="h-6 w-6" />
            </span>
            <div>
                <p class="text-sm font-bold leading-tight text-white">Kedai Kopi Senja</p>
                <p class="text-xs text-kopi-300">{{ $user->peran }}</p>
            </div>
        </div>

        <nav class="flex gap-1 overflow-x-auto px-3 pb-3 md:flex-col md:pb-0">
            @foreach ($menu as [$teks, $nama, $pola, $ic])
                @php $aktif = request()->routeIs(...$pola); @endphp
                <a href="{{ route($nama) }}"
                   class="flex items-center gap-3 whitespace-nowrap rounded-xl px-3 py-2 text-sm transition
                          {{ $aktif ? 'bg-kopi-50 font-semibold text-kopi-900' : 'text-kopi-100 hover:bg-kopi-800' }}">
                    <x-ikon :nama="$ic" class="h-5 w-5 shrink-0" />
                    {{ $teks }}
                </a>
            @endforeach
        </nav>

        {{-- Dasar sidebar: matahari setengah tenggelam, nama pengguna di atasnya --}}
        <div class="relative mt-auto hidden overflow-hidden md:block">
            <div class="pointer-events-none absolute -bottom-20 left-1/2 h-52 w-52 -translate-x-1/2 rounded-full bg-kopi-800" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-20 left-1/2 h-32 w-32 -translate-x-1/2 rounded-full bg-kopi-600" aria-hidden="true"></div>
            <div class="relative z-10 flex items-center gap-3 px-4 pb-4 pt-20">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-kopi-50 text-kopi-900">
                    <x-ikon nama="user" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-kopi-100">{{ $user->username ?? $user->nomor_hp }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- Bagian kanan: judul halaman dan isi --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between gap-3 px-6 pt-6">
            <div>
                <h1 class="text-2xl font-bold">{{ $judul }}</h1>
                <div class="mt-2 h-1 w-10 rounded-full bg-kopi-400"></div>
            </div>

            <div class="flex items-center gap-3">
                @if ($user->peran === 'Manajer')
                    <a href="{{ Route::has('stok.index') ? route('stok.index') : '#' }}"
                       class="relative flex h-10 w-10 items-center justify-center rounded-full border border-kopi-200 bg-white text-kopi-900 hover:bg-kopi-100"
                       title="Bahan menipis">
                        <x-ikon nama="triangle-alert" class="h-5 w-5" />
                        @if ($menipis > 0)
                            <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-kopi-900 px-1 text-xs font-bold text-white">{{ $menipis }}</span>
                        @endif
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-tombol varian="garis" type="submit">
                        <span class="inline-flex items-center gap-2"><x-ikon nama="log-out" class="h-4 w-4" />Logout</span>
                    </x-tombol>
                </form>
            </div>
        </header>

        <main class="flex-1 p-6">
            @if (session('sukses'))
                <div class="mb-4 rounded-xl border border-green-300 bg-green-50 px-4 py-2 text-green-800">{{ session('sukses') }}</div>
            @endif
            @if (session('galat'))
                <div class="mb-4 rounded-xl border border-red-300 bg-red-50 px-4 py-2 text-red-800">{{ session('galat') }}</div>
            @endif
            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-red-300 bg-red-50 px-4 py-2 text-red-800">
                    @foreach ($errors->all() as $galat) <p>{{ $galat }}</p> @endforeach
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>