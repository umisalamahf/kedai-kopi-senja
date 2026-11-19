<x-layout.app judul="Reset Password Pelanggan">
    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">

        <div class="min-w-0">
            <form method="GET" action="{{ route('kasir.pelanggan.index') }}">
                <input type="search" name="q" value="{{ $cari }}" placeholder="Cari nama / nomor HP pelanggan"
                       class="w-full max-w-md rounded-xl border border-kopi-300 bg-white px-4 py-2.5 focus:border-kopi-700 focus:outline-none">
            </form>

            <div class="mt-4 overflow-x-auto rounded-xl border border-kopi-200 bg-white shadow-sm">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-kopi-900 text-kopi-50">
                        <tr>
                            <th class="px-4 py-3">Nama</th>
                            <th class="px-4 py-3">Nomor HP</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pelanggan as $p)
                            <tr class="border-t border-kopi-100">
                                <td class="px-4 py-3">{{ $p->name }}</td>
                                <td class="px-4 py-3">{{ $p->nomor_hp }}</td>
                                <td class="px-4 py-3">
                                    <x-lencana :penuh="$p->wajib_ganti">{{ $p->wajib_ganti ? 'Wajib ganti' : 'Aktif' }}</x-lencana>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('kasir.pelanggan.reset-password', $p) }}"
                                          onsubmit="return confirm('Reset password {{ $p->name }}?')">
                                        @csrf
                                        <x-tombol varian="garis" type="submit" ukuran="kecil">Reset</x-tombol>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-kopi-600">Belum ada pelanggan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $pelanggan->links() }}</div>
        </div>

        @if (session('hasil_reset'))
            @php $hasil = session('hasil_reset'); @endphp
            <x-kartu judul="Hasil Reset Password" class="h-fit">
                <p class="text-sm font-semibold">{{ $hasil['nama'] }} - {{ $hasil['nomor_hp'] }}</p>
                <p class="mt-3 text-sm text-kopi-600">Password sementara</p>
                <p class="mt-1 rounded-lg border border-kopi-300 bg-kopi-50 py-4 text-center text-3xl font-bold tracking-widest">{{ $hasil['password'] }}</p>
                <p class="mt-3 text-xs text-kopi-600">Acak 8 karakter. Sampaikan ke Pelanggan. Pelanggan wajib mengganti saat login.</p>
                <x-tombol href="{{ route('kasir.pelanggan.index') }}" class="mt-4 w-full">Selesai</x-tombol>
            </x-kartu>
        @endif
    </div>
</x-layout.app>
