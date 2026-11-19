
<x-layout.app judul="Kelola Resep">
    @php
        // 18,000 -> "18"; 0,150 -> "0,15"
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
    @endphp

    <p class="mb-4 text-sm text-kopi-600">
        Satu menu terdiri dari satu atau lebih bahan. Menu yang belum punya resep tidak dapat dipesan.
    </p>

    <div class="overflow-x-auto rounded-xl border border-kopi-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-kopi-100 text-kopi-900">
                <tr>
                    <th class="px-4 py-3">Menu</th>
                    <th class="px-4 py-3">Bahan dan takaran</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menu as $m)
                    <tr class="border-t border-kopi-100">
                        <td class="px-4 py-3 font-semibold">{{ $m->nama_menu }}</td>
                        <td class="px-4 py-3">
                            @forelse ($m->resep as $r)
                                <span class="mr-2 inline-block">{{ $r->bahan->nama_bahan }}
                                    <span class="text-kopi-600">{{ $fmt($r->takaran) }} {{ $r->bahan->satuanDasar() }}</span></span>
                            @empty
                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-red-700">Belum ada resep</span>
                            @endforelse
                        </td>
                        <td class="whitespace-nowrap px-4 py-3 text-right">
                            <x-tombol varian="garis" ukuran="kecil" href="{{ route('resep.edit', $m) }}">Atur Resep</x-tombol>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-kopi-600">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout.app>
