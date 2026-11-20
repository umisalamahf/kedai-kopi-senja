<x-layout.app judul="Kelola Bahan">
    @php
        // Format angka: 0,300 menjadi 0,3 dan 1.500,000 menjadi 1.500
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
    @endphp

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-kopi-600">
            Harga bahan per {{ $tanggalHarga ? $tanggalHarga->format('d/m/Y') : 'belum pernah diperbarui' }}.
        </p>
        <x-tombol href="{{ route('bahan.create') }}">Tambah Bahan</x-tombol>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-kopi-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-kopi-900 text-kopi-50">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Satuan</th>
                    <th class="px-4 py-3 text-right">Stok</th>
                    <th class="px-4 py-3 text-right">Batas minimum</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3">Status stok</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahan as $b)
                    <tr class="border-t border-kopi-100 hover:bg-kopi-50">
                        <td class="px-4 py-3 font-semibold">{{ $b->nama_bahan }}</td>
                        <td class="px-4 py-3">{{ $b->satuan }}</td>
                        <td class="px-4 py-3 text-right">
                            {{ $fmt($b->stok) }} {{ $b->satuan }}
                            @if ($b->satuan !== $b->satuanDasar())
                                <span class="block text-xs text-kopi-600">= {{ $fmt($b->stokDasar()) }} {{ $b->satuanDasar() }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">{{ $fmt($b->batas_minimum) }} {{ $b->satuanDasar() }}</td>
                        <td class="px-4 py-3 text-right">Rp{{ rtrim(rtrim(number_format((float) $b->harga_satuan, 2, ',', '.'), '0'), ',') }}</td>
                        <td class="px-4 py-3">
                            @if ($b->menipis())
                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-red-700">Menipis</span>
                            @else
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-green-700">Aman</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <x-tombol varian="garis" href="{{ route('bahan.edit', $b) }}">Ubah</x-tombol>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-kopi-600">Belum ada bahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bahan->links() }}</div>
</x-layout.app>