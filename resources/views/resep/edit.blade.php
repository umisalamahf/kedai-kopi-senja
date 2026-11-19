
<x-layout.app :judul="'Resep: ' . $menu->nama_menu">

    @php
        // 18,000 -> "18"; 0,150 -> "0,15"
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
        $kelasIsian = 'mt-1 w-full rounded-xl border border-kopi-300 bg-white px-4 py-2.5 '
                    . 'focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200';
    @endphp

    <div class="mb-4">
        <x-tombol varian="garis" ukuran="kecil" href="{{ route('menu.index') }}">Kembali ke Kelola Menu</x-tombol>
    </div>

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">

        {{-- Bahan yang sudah ada di resep --}}
        <x-kartu judul="Bahan dalam resep" class="min-w-0">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-kopi-100 text-xs uppercase tracking-wide text-kopi-700">
                        <tr>
                            <th class="px-3 py-2">Bahan</th>
                            <th class="px-3 py-2">Takaran (satuan dasar)</th>
                            <th class="px-3 py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menu->resep as $r)
                            <tr class="border-t border-kopi-100">
                                <td class="px-3 py-2 font-semibold">{{ $r->bahan->nama_bahan }}</td>
                                <td class="px-3 py-2">
                                    <form method="POST" action="{{ route('resep.update', [$menu, $r->bahan]) }}"
                                          class="flex items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input name="takaran" type="number" step="0.001" min="0.001"
                                               value="{{ $r->takaran + 0 }}"
                                               class="w-28 rounded-lg border border-kopi-300 bg-white px-3 py-1.5 text-right focus:border-kopi-700 focus:outline-none">
                                        <span class="text-kopi-600">{{ $r->bahan->satuanDasar() }}</span>
                                        <x-tombol type="submit" varian="garis" ukuran="kecil">Simpan</x-tombol>
                                    </form>
                                </td>
                                <td class="px-3 py-2 text-right">
                                    <form method="POST" action="{{ route('resep.destroy', [$menu, $r->bahan]) }}"
                                          onsubmit="return confirm('Hapus {{ $r->bahan->nama_bahan }} dari resep ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-tombol type="submit" varian="bahaya" ukuran="kecil">Hapus</x-tombol>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-3 py-6 text-center text-kopi-600">
                                    Belum ada bahan. Menu ini tidak dapat dipesan sampai resepnya diisi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-kartu>

        {{-- Tambah bahan ke resep --}}
        <x-kartu judul="Tambah bahan" class="h-fit">
            @if ($bahanTersedia->isEmpty())
                <p class="text-sm text-kopi-600">Semua bahan sudah ada di resep ini.</p>
            @else
                <form method="POST" action="{{ route('resep.store', $menu) }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="id_bahan" class="block text-sm font-semibold">Bahan</label>
                        <select id="id_bahan" name="id_bahan" class="{{ $kelasIsian }}">
                            <option value="" data-satuan="">Pilih bahan</option>
                            @foreach ($bahanTersedia as $b)
                                <option value="{{ $b->id_bahan }}" data-satuan="{{ $b->satuanDasar() }}"
                                        @selected((string) old('id_bahan') === (string) $b->id_bahan)>{{ $b->nama_bahan }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="takaran" class="block text-sm font-semibold">
                            Takaran <span id="satuan-label" class="font-normal text-kopi-600"></span>
                        </label>
                        <input id="takaran" name="takaran" type="number" step="0.001" min="0.001"
                               value="{{ old('takaran') }}" class="{{ $kelasIsian }}">
                    </div>

                    <x-tombol type="submit" class="w-full">Tambah ke Resep</x-tombol>
                </form>
            @endif
        </x-kartu>
    </div>

    <script>
        // Menampilkan satuan dasar bahan yang dipilih di samping label Takaran
        const pilihBahan = document.getElementById('id_bahan');
        const labelSatuan = document.getElementById('satuan-label');

        if (pilihBahan) {
            const perbaruiSatuan = () => {
                const opsi = pilihBahan.options[pilihBahan.selectedIndex];
                const satuan = opsi ? opsi.dataset.satuan : '';
                labelSatuan.textContent = satuan ? '(dalam ' + satuan + ')' : '';
            };
            pilihBahan.addEventListener('change', perbaruiSatuan);
            perbaruiSatuan();
        }
    </script>

</x-layout.app>
