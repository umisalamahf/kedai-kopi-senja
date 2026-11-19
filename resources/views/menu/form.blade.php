
<x-layout.app :judul="$menu->exists ? 'Ubah Menu' : 'Tambah Menu'">

    @php
        $kelasIsian = 'mt-1 w-full rounded-xl border border-kopi-300 bg-white px-4 py-2.5 '
                    . 'focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200';
    @endphp

    <x-kartu class="max-w-lg">
        <form method="POST"
              action="{{ $menu->exists ? route('menu.update', $menu) : route('menu.store') }}"
              class="space-y-4">
            @csrf
            @if ($menu->exists)
                @method('PUT')
            @endif

            <div>
                <label for="nama_menu" class="block text-sm font-semibold">Nama menu</label>
                <input id="nama_menu" name="nama_menu" type="text"
                       value="{{ old('nama_menu', $menu->nama_menu) }}"
                       class="{{ $kelasIsian }}">
            </div>

            <div>
                <label for="kategori" class="block text-sm font-semibold">Kategori</label>
                <select id="kategori" name="kategori" class="{{ $kelasIsian }}">
                    @foreach (\App\Models\Menu::KATEGORI as $k)
                        <option value="{{ $k }}" @selected(old('kategori', $menu->kategori) === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="harga_jual" class="block text-sm font-semibold">Harga jual (Rp)</label>
                <input id="harga_jual" name="harga_jual" type="number" step="0.01" min="1"
                       value="{{ old('harga_jual', $menu->exists ? $menu->harga_jual + 0 : '') }}"
                       class="{{ $kelasIsian }}">
                <p class="mt-1 text-xs text-kopi-600">
                    Perubahan harga hanya berlaku untuk pesanan berikutnya. Struk lama tidak berubah.
                </p>
            </div>

            <div class="flex gap-2">
                <x-tombol type="submit">Simpan</x-tombol>
                <x-tombol varian="garis" href="{{ route('menu.index') }}">Batal</x-tombol>
            </div>
        </form>
    </x-kartu>
</x-layout.app>
