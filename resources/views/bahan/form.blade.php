@extends('layouts.app')

@section('judul', $bahan->exists ? 'Ubah Bahan' : 'Tambah Bahan')

@section('isi')
    <h1 class="mb-4 text-xl font-semibold">{{ $bahan->exists ? 'Ubah Bahan' : 'Tambah Bahan' }}</h1>

    <form method="POST"
          action="{{ $bahan->exists ? route('bahan.update', $bahan) : route('bahan.store') }}"
          class="max-w-lg space-y-4 rounded-xl bg-white p-6 shadow">
        @csrf
        @if ($bahan->exists)
            @method('PUT') 
        @endif

        <div>
            <label for="nama_bahan" class="block text-sm font-medium">Nama bahan</label>
            <input id="nama_bahan" name="nama_bahan" type="text"
                   value="{{ old('nama_bahan', $bahan->nama_bahan) }}"
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            @error('nama_bahan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="satuan" class="block text-sm font-medium">Satuan</label>
            @if ($bahan->exists)
                <input id="satuan" type="text" value="{{ $bahan->satuan }}" disabled
                       class="mt-1 w-full rounded border border-gray-200 bg-gray-100 px-3 py-2">
            @else
                <select id="satuan" name="satuan" class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
                    @foreach (array_keys(\App\Models\Bahan::FAKTOR) as $satuan)
                        <option value="{{ $satuan }}" @selected(old('satuan') === $satuan)>{{ $satuan }}</option>
                    @endforeach
                </select>
                @error('satuan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
            @endif
        </div>

        <div>
            <label for="batas_minimum" class="block text-sm font-medium">Batas minimum (satuan dasar: g, ml, atau pcs)</label>
            <input id="batas_minimum" name="batas_minimum" type="number" step="0.001" min="0"
                   value="{{ old('batas_minimum', $bahan->batas_minimum ?? 0) }}"
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            @error('batas_minimum') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="harga_satuan" class="block text-sm font-medium">Harga per satuan (Rp)</label>
            <input id="harga_satuan" name="harga_satuan" type="number" step="0.01" min="0"
                   value="{{ old('harga_satuan', $bahan->harga_satuan ?? 0) }}"
                   class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            @error('harga_satuan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex gap-2">
            <button type="submit" class="rounded bg-amber-700 px-4 py-2 text-white hover:bg-amber-800">Simpan</button>
            <a href="{{ route('bahan.index') }}" class="rounded border px-4 py-2 hover:bg-gray-50">Batal</a>
        </div>
    </form>
@endsection
