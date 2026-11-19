
<x-layout.app judul="Batas Minimum">
    @php
        // 0,300 -> "0,3"; 20,000 -> "20"
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
    @endphp

    <p class="mb-4 text-sm text-kopi-600">
        Batas minimum ditulis dalam satuan dasar bahan (g, ml, atau pcs). Bahan dianggap menipis
        bila stoknya sama dengan atau kurang dari batas ini.
    </p>

    <div class="overflow-x-auto rounded-xl border border-kopi-200 bg-white shadow-sm">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-kopi-100 text-kopi-900">
                <tr>
                    <th class="px-4 py-3">Bahan</th>
                    <th class="px-4 py-3 text-right">Stok</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Batas minimum</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahan as $b)
                    <tr class="border-t border-kopi-100">
                        <td class="px-4 py-3 font-semibold">{{ $b->nama_bahan }}</td>
                        <td class="px-4 py-3 text-right">{{ $fmt($b->stokDasar()) }} {{ $b->satuanDasar() }}</td>
                        <td class="px-4 py-3">
                            @if ($b->menipis())
                                <span class="rounded-full bg-red-100 px-2 py-0.5 text-red-700">Menipis</span>
                            @else
                                <span class="rounded-full bg-green-100 px-2 py-0.5 text-green-700">Aman</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('batas-minimum.update', $b) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input name="batas_minimum" type="number" step="0.001" min="0"
                                       value="{{ $b->batas_minimum + 0 }}"
                                       class="w-32 rounded-lg border border-kopi-300 bg-white px-3 py-1.5 text-right focus:border-kopi-700 focus:outline-none">
                                <span class="text-kopi-600">{{ $b->satuanDasar() }}</span>
                                <x-tombol type="submit" varian="garis" ukuran="kecil">Simpan</x-tombol>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-4 py-8 text-center text-kopi-600">Belum ada bahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layout.app>
