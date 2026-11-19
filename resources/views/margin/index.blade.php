
<x-layout.app judul="HPP & Margin">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-kopi-600">
            HPP dihitung dari resep dan harga bahan per satuan dasar.
            Harga bahan per {{ $tanggalHarga ? $tanggalHarga->format('d/m/Y') : 'belum pernah diperbarui' }}.
        </p>
        <form method="POST" action="{{ route('bahan.perbarui-harga') }}">
            @csrf
            <x-tombol type="submit" varian="garis">Perbarui harga dari Supplier</x-tombol>
        </form>
    </div>

    <div class="overflow-x-auto rounded-xl border border-kopi-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-kopi-100 text-kopi-900">
                <tr>
                    <th class="px-4 py-3">Menu</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-right">Harga jual</th>
                    <th class="px-4 py-3 text-right">HPP</th>
                    <th class="px-4 py-3 text-right">Margin</th>
                    <th class="px-4 py-3 text-right">Margin %</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($baris as $b)
                    <tr class="border-t border-kopi-100 {{ $b->aktif ? '' : 'bg-kopi-50 text-kopi-600' }}">
                        <td class="px-4 py-3 font-semibold">
                            {{ $b->nama }}
                            @unless ($b->aktif)
                                <span class="ml-1 rounded-full bg-kopi-100 px-2 py-0.5 text-xs font-normal">Nonaktif</span>
                            @endunless
                        </td>
                        <td class="px-4 py-3">{{ $b->kategori }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format($b->harga, 0, ',', '.') }}</td>
                        @if ($b->punya_resep)
                            <td class="px-4 py-3 text-right">Rp {{ number_format($b->hpp, 2, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right font-semibold {{ $b->margin < 0 ? 'text-red-700' : '' }}">
                                Rp {{ number_format($b->margin, 2, ',', '.') }}
                            </td>
                            <td class="px-4 py-3 text-right {{ $b->margin < 0 ? 'text-red-700' : '' }}">
                                {{ number_format($b->persen, 1, ',', '.') }}%
                            </td>
                        @else
                            <td colspan="3" class="px-4 py-3 text-right">
                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-red-700">Belum ada resep</span>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-kopi-600">Belum ada menu.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout.app>
