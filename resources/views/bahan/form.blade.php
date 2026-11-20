<x-layout.app :judul="$bahan->exists ? 'Ubah Bahan' : 'Tambah Bahan'">

    @php
        $kelasIsian = 'mt-1 w-full rounded-xl border border-kopi-300 bg-white px-4 py-2.5 '
                    . 'focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200';
    @endphp

    <x-kartu class="max-w-lg">
        <form method="POST"
              action="{{ $bahan->exists ? route('bahan.update', $bahan) : route('bahan.store') }}"
              class="space-y-4">
            @csrf
            @if ($bahan->exists)
                @method('PUT')
            @endif

            <div>
                <label for="nama_bahan" class="block text-sm font-semibold">Nama bahan</label>
                <input id="nama_bahan" name="nama_bahan" type="text"
                       value="{{ old('nama_bahan', $bahan->nama_bahan) }}"
                       class="{{ $kelasIsian }}">
            </div>

            <div>
                <label for="satuan" class="block text-sm font-semibold">Satuan</label>
                @if ($bahan->exists)
                    <input id="satuan" type="text" value="{{ $bahan->satuan }}" disabled
                           class="mt-1 w-full rounded-lg border border-kopi-200 bg-kopi-50 px-3 py-2">
                @else
                    <select id="satuan" name="satuan" class="{{ $kelasIsian }}">
                        @foreach (\App\Models\Bahan::SATUAN_DASAR as $satuan)
                            <option value="{{ $satuan }}" @selected(old('satuan') === $satuan)>
                                {{ ['g' => 'gram (g)', 'ml' => 'mililiter (ml)', 'pcs' => 'pcs'][$satuan] }}
                            </option>
                        @endforeach
                    </select>
                @endif
            </div>

            <div>
                <label for="batas_minimum" class="block text-sm font-semibold">Batas minimum (satuan dasar: g, ml, atau pcs)</label>
                <input id="batas_minimum" name="batas_minimum" type="number" step="0.001" min="0"
                       value="{{ old('batas_minimum', $bahan->batas_minimum ?? 0) }}"
                       class="{{ $kelasIsian }}">
            </div>

            <div>
                <label for="harga_satuan" class="block text-sm font-semibold">Harga per satuan (Rp per g, ml, atau pcs)</label>
                <input id="harga_satuan" name="harga_satuan" type="number" step="0.01" min="0"
                       value="{{ old('harga_satuan', $bahan->harga_satuan ?? 0) }}"
                       class="{{ $kelasIsian }}">
            </div>

            <div class="flex gap-2">
                <x-tombol type="submit">Simpan</x-tombol>
                <x-tombol varian="garis" href="{{ route('bahan.index') }}">Batal</x-tombol>
            </div>
        </form>
    </x-kartu>
</x-layout.app>