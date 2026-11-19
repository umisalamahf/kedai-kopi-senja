
<x-layout.app judul="Stok Masuk">
    @php
        // 0,300 -> "0,3"; 20,000 -> "20"
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
        $kelasIsian = 'mt-1 w-full rounded-xl border border-kopi-300 bg-white px-4 py-2.5 '
                    . 'focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200';
    @endphp

    <div class="grid gap-6 xl:grid-cols-[22rem_1fr]">

        {{-- Form stok masuk --}}
        <x-kartu judul="Catat Stok Masuk" class="h-fit">
            <form method="POST" action="{{ route('stok.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="tanggal" class="block text-sm font-semibold">Tanggal pembelian</label>
                    <input id="tanggal" name="tanggal" type="date"
                           max="{{ now()->format('Y-m-d') }}"
                           value="{{ old('tanggal', now()->format('Y-m-d')) }}"
                           class="{{ $kelasIsian }}">
                </div>

                <div>
                    <label for="id_bahan" class="block text-sm font-semibold">Bahan</label>
                    <select id="id_bahan" name="id_bahan" class="{{ $kelasIsian }}">
                        <option value="" data-satuan="">Pilih bahan</option>
                        @foreach ($semuaBahan as $b)
                            <option value="{{ $b->id_bahan }}" data-satuan="{{ $b->satuan }}"
                                    @selected((string) old('id_bahan') === (string) $b->id_bahan)>{{ $b->nama_bahan }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-semibold">
                        Jumlah <span id="satuan-label" class="font-normal text-kopi-600"></span>
                    </label>
                    <input id="jumlah" name="jumlah" type="number" step="0.001" min="0.001"
                           value="{{ old('jumlah') }}" class="{{ $kelasIsian }}">
                </div>

                <x-tombol type="submit" class="w-full">Catat Stok Masuk</x-tombol>
            </form>
        </x-kartu>

        <div class="min-w-0 space-y-6">

            {{-- Bahan menipis: stok sama dengan atau kurang dari batas minimum --}}
            <x-kartu judul="Bahan Menipis">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-kopi-100 text-xs uppercase tracking-wide text-kopi-700">
                            <tr>
                                <th class="px-3 py-2">Bahan</th>
                                <th class="px-3 py-2 text-right">Stok</th>
                                <th class="px-3 py-2 text-right">Batas minimum</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menipis as $b)
                                <tr class="border-t border-kopi-100">
                                    <td class="px-3 py-2 font-semibold">{{ $b->nama_bahan }}</td>
                                    <td class="px-3 py-2 text-right">{{ $fmt($b->stokDasar()) }} {{ $b->satuanDasar() }}</td>
                                    <td class="px-3 py-2 text-right">{{ $fmt($b->batas_minimum) }} {{ $b->satuanDasar() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="px-3 py-4 text-center text-kopi-600">Semua bahan aman.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-kartu>

            {{-- Riwayat stok masuk --}}
            <x-kartu judul="Riwayat Stok Masuk">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-kopi-100 text-xs uppercase tracking-wide text-kopi-700">
                            <tr>
                                <th class="px-3 py-2">Tanggal</th>
                                <th class="px-3 py-2">Bahan</th>
                                <th class="px-3 py-2 text-right">Jumlah</th>
                                <th class="px-3 py-2">Dicatat oleh</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $r)
                                <tr class="border-t border-kopi-100">
                                    <td class="px-3 py-2">{{ $r->tanggal->format('d/m/Y') }}</td>
                                    <td class="px-3 py-2">{{ $r->bahan->nama_bahan }}</td>
                                    <td class="px-3 py-2 text-right">{{ $fmt($r->jumlah) }} {{ $r->bahan->satuan }}</td>
                                    <td class="px-3 py-2">{{ $r->manajer->name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-3 py-4 text-center text-kopi-600">Belum ada stok masuk.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $riwayat->links() }}</div>
            </x-kartu>
        </div>
    </div>

    <script>
        // Menampilkan satuan bahan yang dipilih di samping label Jumlah
        const pilihBahan = document.getElementById('id_bahan');
        const labelSatuan = document.getElementById('satuan-label');

        function perbaruiSatuan() {
            const opsi = pilihBahan.options[pilihBahan.selectedIndex];
            const satuan = opsi ? opsi.dataset.satuan : '';
            labelSatuan.textContent = satuan ? '(dalam ' + satuan + ')' : '';
        }

        pilihBahan.addEventListener('change', perbaruiSatuan);
        perbaruiSatuan();
    </script>
</x-layout.app>
