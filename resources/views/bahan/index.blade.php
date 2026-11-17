<x-layout.app judul="Kelola Bahan">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-kopi-600">
            Harga bahan per {{ $tanggalHarga ? $tanggalHarga->format('d/m/Y') : 'belum pernah diperbarui' }}.
            Bahan tidak dihapus; bahan yang tidak dipakai lagi cukup dinonaktifkan.
        </p>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('bahan.perbarui-harga') }}">
                @csrf
                <x-tombol type="submit" varian="garis">Perbarui harga dari Supplier</x-tombol>
            </form>
            <x-tombol href="{{ route('bahan.create') }}">Tambah Bahan</x-tombol>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl border border-kopi-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-kopi-100 text-kopi-900">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Satuan</th>
                    <th class="px-4 py-3 text-right">Stok</th>
                    <th class="px-4 py-3 text-right">Batas minimum</th>
                    <th class="px-4 py-3 text-right">Harga</th>
                    <th class="px-4 py-3">Status stok</th>
                    <th class="px-4 py-3">Aktif</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahan as $b)
                    <tr class="border-t border-kopi-100 {{ $b->aktif ? '' : 'bg-kopi-50 text-kopi-600' }}">
                        <td class="px-4 py-3 font-semibold">{{ $b->nama_bahan }}</td>
                        <td class="px-4 py-3">{{ $b->satuan }}</td>
                        <td class="px-4 py-3 text-right">{{ number_format((float) $b->stok, 3, ',', '.') }}</td>
                        <td class="px-4 py-3 text-right">
                            {{ number_format((float) $b->batas_minimum, 3, ',', '.') }} {{ $b->satuanDasar() }}
                        </td>
                        <td class="px-4 py-3 text-right">Rp{{ number_format((float) $b->harga_satuan, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if ($b->menipis())
                                <span class="rounded bg-red-100 px-2 py-0.5 text-red-700">Menipis</span>
                            @else
                                <span class="rounded bg-green-100 px-2 py-0.5 text-green-700">Aman</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($b->aktif)
                                <span class="rounded bg-green-100 px-2 py-0.5 text-green-700">Aktif</span>
                            @else
                                <span class="rounded bg-kopi-100 px-2 py-0.5 text-kopi-700">Nonaktif</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <form method="POST" action="{{ route('bahan.status', $b) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <x-tombol type="submit" varian="garis" ukuran="kecil">
                                    {{ $b->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </x-tombol>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-8 text-center text-kopi-600">Belum ada bahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bahan->links() }}</div>
</x-layout.app>
