<x-layout.app judul="Dashboard">

    @if ($menipis->count() > 0)
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl bg-kopi-900 px-5 py-4 text-white">
            <div>
                <p class="font-semibold">Peringatan: {{ $menipis->count() }} bahan menyentuh batas minimum</p>
                <p class="text-sm text-kopi-200">Segera catat stok baru agar menu tetap bisa dipesan.</p>
            </div>
            <x-tombol varian="garis" href="{{ route('stok.index') }}">Lihat Daftar</x-tombol>
        </div>
    @endif

    <div class="mt-6 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-kartu><p class="text-sm text-kopi-600">Penjualan Hari Ini</p><p class="mt-1 text-2xl font-bold">{{ \App\Support\Angka::rupiah($penjualanHariIni) }}</p></x-kartu>
        <x-kartu><p class="text-sm text-kopi-600">Jumlah Pesanan</p><p class="mt-1 text-2xl font-bold">{{ $jumlahPesanan }}</p></x-kartu>
        <x-kartu><p class="text-sm text-kopi-600">Menu Aktif</p><p class="mt-1 text-2xl font-bold">{{ $menuAktif }}</p></x-kartu>
        <x-kartu><p class="text-sm text-kopi-600">Bahan Menipis</p><p class="mt-1 text-2xl font-bold">{{ $menipis->count() }}</p></x-kartu>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_24rem]">
        <x-kartu judul="Penjualan per Menu (7 hari)">
            @php $maks = $terlaris->max('porsi') ?? 0; @endphp
            <div class="space-y-3">
                @forelse ($terlaris as $t)
                    <x-batang :label="$t->nama_menu" :nilai="(int) $t->porsi" :maks="$maks" />
                @empty
                    <p class="text-sm text-kopi-600">Belum ada penjualan dalam 7 hari terakhir.</p>
                @endforelse
            </div>
        </x-kartu>

        <x-kartu judul="Bahan Menipis">
            <table class="w-full text-left text-sm">
                <thead class="bg-kopi-100">
                    <tr><th class="px-3 py-2">Bahan</th><th class="px-3 py-2 text-right">Stok</th><th class="px-3 py-2 text-right">Min</th></tr>
                </thead>
                <tbody>
                    @forelse ($menipis as $b)
                        <tr class="border-t border-kopi-100">
                            <td class="px-3 py-2">{{ $b->nama_bahan }}</td>
                            <td class="px-3 py-2 text-right">{{ \App\Support\Angka::format($b->stok) }} {{ $b->labelSatuan() }}</td>
                            <td class="px-3 py-2 text-right">{{ \App\Support\Angka::format($b->batas_minimum) }} {{ $b->labelSatuan($b->satuanDasar()) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-3 py-4 text-center text-kopi-600">Semua bahan aman.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <x-tombol href="{{ route('stok.index') }}" class="mt-4 w-full">Catat Stok Bahan</x-tombol>
        </x-kartu>
    </div>
</x-layout.app>
