<x-layout.app judul="Penyesuaian Stok">
    @php
        // 0,300 -> "0,3"; 20,000 -> "20"
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
        $kelasIsian = 'mt-1 w-full rounded-xl border border-kopi-300 bg-white px-4 py-2.5 '
                    . 'focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200';
        $jenisLama = old('jenis', 'Rusak');
    @endphp

    <div class="grid gap-6 xl:grid-cols-[22rem_1fr]">

        {{-- Form penyesuaian --}}
        <x-kartu judul="Catat Penyesuaian" class="h-fit">
            <form method="POST" action="{{ route('penyesuaian.store') }}" class="space-y-4">
                @csrf

                <div>
                    <p class="text-sm font-semibold">Jenis</p>
                    <div class="mt-1 flex gap-6 text-sm">
                        <label class="flex items-center gap-2"><input type="radio" name="jenis" value="Rusak" @checked($jenisLama === 'Rusak')> Bahan rusak</label>
                        <label class="flex items-center gap-2"><input type="radio" name="jenis" value="Opname" @checked($jenisLama === 'Opname')> Opname</label>
                    </div>
                </div>

                <div>
                    <label for="id_bahan" class="block text-sm font-semibold">Bahan</label>
                    <select id="id_bahan" name="id_bahan" class="{{ $kelasIsian }}">
                        <option value="" data-satuan="" data-stok="">Pilih bahan</option>
                        @foreach ($semuaBahan as $b)
                            <option value="{{ $b->id_bahan }}" data-satuan="{{ $b->satuan }}" data-stok="{{ $fmt($b->stok) }}"
                                    @selected((string) old('id_bahan') === (string) $b->id_bahan)>{{ $b->nama_bahan }}</option>
                        @endforeach
                    </select>
                    <p id="stok-sistem" class="mt-1 text-xs text-kopi-600"></p>
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-semibold">
                        <span id="label-jumlah">Jumlah yang rusak</span>
                        <span id="satuan-label" class="font-normal text-kopi-600"></span>
                    </label>
                    <input id="jumlah" name="jumlah" type="number" step="0.001" min="0"
                           value="{{ old('jumlah') }}" class="{{ $kelasIsian }}">
                </div>

                <div>
                    <label for="alasan" class="block text-sm font-semibold">Alasan (wajib)</label>
                    <textarea id="alasan" name="alasan" rows="3" maxlength="255" class="{{ $kelasIsian }}"
                              placeholder="Contoh: susu basi, atau hasil hitung fisik akhir bulan">{{ old('alasan') }}</textarea>
                </div>

                <x-tombol type="submit" class="w-full">Simpan Penyesuaian</x-tombol>
            </form>
        </x-kartu>

        {{-- Riwayat --}}
        <x-kartu judul="Riwayat Penyesuaian" class="min-w-0">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-kopi-100 text-xs uppercase tracking-wide text-kopi-700">
                        <tr>
                            <th class="px-3 py-2">Waktu</th>
                            <th class="px-3 py-2">Bahan</th>
                            <th class="px-3 py-2">Jenis</th>
                            <th class="px-3 py-2 text-right">Sebelum</th>
                            <th class="px-3 py-2 text-right">Sesudah</th>
                            <th class="px-3 py-2 text-right">Selisih</th>
                            <th class="px-3 py-2">Alasan</th>
                            <th class="px-3 py-2">Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $r)
                            @php $selisih = (float) $r->selisih; @endphp
                            <tr class="border-t border-kopi-100 hover:bg-kopi-50">
                                <td class="whitespace-nowrap px-3 py-2">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-3 py-2 font-semibold">{{ $r->bahan->nama_bahan }}</td>
                                <td class="px-3 py-2">{{ $r->jenis === 'Rusak' ? 'Bahan rusak' : 'Opname' }}</td>
                                <td class="whitespace-nowrap px-3 py-2 text-right">{{ $fmt($r->stok_sebelum) }} {{ $r->bahan->satuan }}</td>
                                <td class="whitespace-nowrap px-3 py-2 text-right">{{ $fmt($r->stok_sesudah) }} {{ $r->bahan->satuan }}</td>
                                <td class="whitespace-nowrap px-3 py-2 text-right font-semibold {{ $selisih < 0 ? 'text-red-700' : 'text-green-700' }}">
                                    {{ $selisih > 0 ? '+' : '' }}{{ $fmt($selisih) }} {{ $r->bahan->satuan }}
                                </td>
                                <td class="px-3 py-2">{{ $r->alasan }}</td>
                                <td class="whitespace-nowrap px-3 py-2">{{ $r->manajer->name }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-3 py-4 text-center text-kopi-600">Belum ada penyesuaian stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $riwayat->links() }}</div>
        </x-kartu>
    </div>

    <script>
        const pilih = document.getElementById('id_bahan');

        // Label dan keterangan stok mengikuti bahan dan jenis yang dipilih
        function segarkan() {
            const opsi = pilih.options[pilih.selectedIndex];
            const satuan = opsi.dataset.satuan || '';
            const opname = document.querySelector('input[name="jenis"]:checked').value === 'Opname';

            document.getElementById('satuan-label').textContent = satuan ? '(' + satuan + ')' : '';
            document.getElementById('stok-sistem').textContent = satuan ? 'Stok di sistem: ' + opsi.dataset.stok + ' ' + satuan : '';
            document.getElementById('label-jumlah').textContent = opname ? 'Stok hasil hitung fisik' : 'Jumlah yang rusak';
        }

        pilih.addEventListener('change', segarkan);
        document.querySelectorAll('input[name="jenis"]').forEach((r) => r.addEventListener('change', segarkan));
        segarkan();
    </script>
</x-layout.app>