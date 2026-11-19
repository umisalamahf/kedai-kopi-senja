
<x-layout.app judul="Kelola Menu">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-kopi-600">
            Menu tidak dapat dihapus. Menu yang tidak dijual lagi cukup dinonaktifkan.
        </p>
        <x-tombol href="{{ route('menu.create') }}">Tambah Menu</x-tombol>
    </div>

    <div class="overflow-x-auto rounded-xl border border-kopi-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-kopi-100 text-kopi-900">
                <tr>
                    <th class="px-4 py-3">Nama menu</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-right">Harga jual</th>
                    <th class="px-4 py-3">Resep</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menu as $m)
                    <tr class="border-t border-kopi-100 {{ $m->aktif ? '' : 'bg-kopi-50 text-kopi-600' }}">
                        <td class="px-4 py-3 font-semibold">{{ $m->nama_menu }}</td>
                        <td class="px-4 py-3">{{ $m->kategori }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format((float) $m->harga_jual, 0, ',', '.') }}</td>
                        <td class="px-4 py-3">
                            @if ($m->resep_count > 0)
                                {{ $m->resep_count }} bahan
                            @else
                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-red-700">Belum ada resep</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if (! $m->aktif)
                                <span class="rounded-full bg-kopi-100 px-2 py-0.5 text-kopi-700">Nonaktif</span>
                            @elseif ($m->habis())
                                <span class="rounded bg-red-100 px-2 py-0.5 text-red-700">Habis</span>
                            @else
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-green-700">Aktif</span>
                            @endif
                        </td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <x-tombol varian="garis" ukuran="kecil" href="{{ route('menu.edit', $m) }}">Ubah</x-tombol>
                            <x-tombol varian="garis" ukuran="kecil" href="{{ route('resep.edit', $m) }}">Resep</x-tombol>
                            <form method="POST" action="{{ route('menu.status', $m) }}" class="inline">
                                @csrf
                                @method('PATCH')
                                <x-tombol type="submit" varian="garis" ukuran="kecil">
                                    {{ $m->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                </x-tombol>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-kopi-600">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout.app>
