@extends('layouts.app')

@section('judul', 'Bahan')

@section('isi')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-semibold">Daftar Bahan</h1>
            <p class="text-sm text-gray-600">
                Harga bahan per {{ $tanggalHarga ? $tanggalHarga->format('d/m/Y') : 'belum pernah diperbarui' }}
            </p>
        </div>
        <div class="flex gap-2">
            <form method="POST" action="{{ route('bahan.perbarui-harga') }}">
                @csrf
                <button type="submit"
                        class="rounded border border-amber-700 px-4 py-2 text-amber-800 hover:bg-amber-50">Perbarui harga dari Supplier</button>
            </form>
            <a href="{{ route('bahan.create') }}"
               class="rounded bg-amber-700 px-4 py-2 text-white hover:bg-amber-800">Tambah Bahan</a>
        </div>
    </div>

    <div class="overflow-x-auto rounded-xl bg-white shadow">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-amber-100">
                <tr>
                    <th class="px-4 py-2">Nama</th>
                    <th class="px-4 py-2">Satuan</th>
                    <th class="px-4 py-2 text-right">Stok</th>
                    <th class="px-4 py-2 text-right">Batas minimum</th>
                    <th class="px-4 py-2 text-right">Harga</th>
                    <th class="px-4 py-2">Status</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bahan as $b)
                    <tr class="border-t">
                        <td class="px-4 py-2">{{ $b->nama_bahan }}</td>
                        <td class="px-4 py-2">{{ $b->satuan }}</td>
                        <td class="px-4 py-2 text-right">{{ number_format((float) $b->stok, 3, ',', '.') }}</td>
                        <td class="px-4 py-2 text-right">
                            {{ number_format((float) $b->batas_minimum, 3, ',', '.') }} {{ $b->satuanDasar() }}
                        </td>
                        <td class="px-4 py-2 text-right">Rp{{ number_format((float) $b->harga_satuan, 0, ',', '.') }} / {{ $b->satuan }}</td>
                        <td class="px-4 py-2">
                            @if ($b->menipis())
                                <span class="rounded bg-red-100 px-2 py-0.5 text-red-700">Menipis</span>
                            @else
                                <span class="rounded bg-green-100 px-2 py-0.5 text-green-700">Aman</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('bahan.edit', $b) }}" class="text-amber-800 hover:underline">Ubah</a>
                            <form method="POST" action="{{ route('bahan.destroy', $b) }}" class="inline"
                                  onsubmit="return confirm('Hapus bahan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ml-2 text-red-700 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-6 text-center text-gray-500">Belum ada bahan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $bahan->links() }}</div>
@endsection
