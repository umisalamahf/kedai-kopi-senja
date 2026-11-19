
<x-layout.app judul="Daftar Pesanan">
    @php
        $filter = ['Semua' => null, 'Baru' => 'Baru', 'Diproses' => 'Diproses', 'Selesai' => 'Selesai', 'Dibatalkan' => 'Dibatalkan'];
    @endphp

    <div class="grid gap-6 xl:grid-cols-[1fr_22rem]">

        {{-- Kiri: filter dan tabel --}}
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-2">
                @foreach ($filter as $teks => $nilai)
                    <a href="{{ route('kasir.pesanan.index', array_filter(['status' => $nilai, 'q' => $cari])) }}"
                       class="rounded-full border border-kopi-900 px-4 py-1 text-sm font-semibold
                              {{ $status === $nilai ? 'bg-kopi-900 text-white' : 'bg-white text-kopi-900 hover:bg-kopi-100' }}">
                        {{ $teks }}
                    </a>
                @endforeach

                <form method="GET" action="{{ route('kasir.pesanan.index') }}" class="ml-auto">
                    @if ($status) <input type="hidden" name="status" value="{{ $status }}"> @endif
                    <input type="search" name="q" value="{{ $cari }}" placeholder="Cari no. pesanan"
                           class="rounded-lg border border-kopi-300 bg-white px-3 py-1.5 text-sm focus:border-kopi-700 focus:outline-none">
                </form>
            </div>

            <div class="mt-4 overflow-x-auto rounded-xl border border-kopi-200 bg-white shadow-sm">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-kopi-100 text-kopi-900">
                        <tr>
                            <th class="px-4 py-3">No. Pesanan</th>
                            <th class="px-4 py-3">Meja</th>
                            <th class="px-4 py-3">Sumber</th>
                            <th class="px-4 py-3 text-right">Total</th>
                            <th class="px-4 py-3">Bayar</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftar as $p)
                            <tr class="border-t border-kopi-100 {{ $dipilih?->id_pesanan === $p->id_pesanan ? 'bg-kopi-50' : '' }}">
                                <td class="px-4 py-3 font-semibold">#{{ $p->nomor }}</td>
                                <td class="px-4 py-3">{{ $p->nomor_meja }}</td>
                                <td class="px-4 py-3">{{ $p->sumber_pesanan }}</td>
                                <td class="px-4 py-3 text-right">Rp {{ number_format((float) $p->total_harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $p->metode_pembayaran }}</td>
                                <td class="px-4 py-3"><x-status-pesanan :status="$p->status" /></td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <x-tombol varian="garis" ukuran="kecil" href="{{ route('kasir.pesanan.show', $p) }}">Struk</x-tombol>
                                    <x-tombol varian="garis" ukuran="kecil"
                                              href="{{ route('kasir.pesanan.index', array_merge(request()->query(), ['lihat' => $p->id_pesanan])) }}">Detail</x-tombol>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-8 text-center text-kopi-600">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $daftar->links() }}</div>
        </div>

        {{-- Kanan: panel detail --}}
        @if ($dipilih)
            <x-kartu :judul="'Detail #' . $dipilih->nomor" class="h-fit">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-kopi-600">Meja</dt><dd class="font-semibold">{{ $dipilih->nomor_meja }}</dd></div>
                    <div class="flex justify-between"><dt class="text-kopi-600">Sumber</dt><dd class="font-semibold">{{ $dipilih->sumber_pesanan }}</dd></div>
                    <div class="flex justify-between"><dt class="text-kopi-600">Pembayaran</dt><dd class="font-semibold">{{ $dipilih->metode_pembayaran }}</dd></div>
                    <div class="flex items-center justify-between">
                        <dt class="text-kopi-600">Status</dt>
                        <dd><x-status-pesanan :status="$dipilih->status" /></dd>
                    </div>
                </dl>

                <div class="mt-4 space-y-1 border-t border-kopi-100 pt-4 text-sm">
                    @foreach ($dipilih->detail as $d)
                        <div class="flex justify-between">
                            <span>{{ $d->jumlah }}x {{ $d->menu->nama_menu }}</span>
                            <span>Rp {{ number_format((float) $d->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 space-y-1 rounded-xl bg-kopi-100 p-4 text-sm">
                    <div class="flex justify-between text-kopi-600"><span>Service (5%)</span><span>Rp {{ number_format((float) $dipilih->service_charge, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-kopi-600"><span>Pajak (10%)</span><span>Rp {{ number_format((float) $dipilih->pajak, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between text-base font-bold"><span>Total</span><span>Rp {{ number_format((float) $dipilih->total_harga, 0, ',', '.') }}</span></div>
                </div>

                @php $berikut = ['Baru' => 'Diproses', 'Diproses' => 'Selesai'][$dipilih->status] ?? null; @endphp

                <div class="mt-5 space-y-3">
                    <p class="text-sm font-semibold">Ubah Status</p>

                    @if ($berikut)
                        <form method="POST" action="{{ route('kasir.pesanan.status', $dipilih) }}"
                              onsubmit="this.querySelector('button').disabled = true">
                            @csrf
                            <input type="hidden" name="status" value="{{ $berikut }}">
                            <x-tombol type="submit" class="w-full">
                                {{ $berikut === 'Diproses' ? 'Proses' : 'Selesai' }}
                            </x-tombol>
                        </form>
                    @else
                        <p class="text-sm text-kopi-600">Pesanan {{ strtolower($dipilih->status) }}: status tidak dapat diubah lagi.</p>
                    @endif

                    <form method="POST" action="{{ route('kasir.pesanan.batal', $dipilih) }}"
                          onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <x-tombol varian="bahaya" type="submit" class="w-full" :disabled="$dipilih->status !== 'Baru'">Batalkan Pesanan</x-tombol>
                    </form>
                    <p class="text-xs text-kopi-600">Batal mengembalikan stok bahan. Hanya bisa saat status Baru.</p>
                </div>
            </x-kartu>
        @endif
    </div>
</x-layout.app>
