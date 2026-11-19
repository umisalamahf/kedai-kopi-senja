<x-layout.app judul="Laporan">
    @php
        // 0,300 -> "0,3"; 20,000 -> "20"
        $fmt = fn ($n) => rtrim(rtrim(number_format((float) $n, 3, ',', '.'), '0'), ',');
    @endphp

    <div class="space-y-6">

        {{-- 1. Penjualan per menu per periode --}}
        <x-kartu judul="Penjualan per Menu">
            <form method="GET" action="{{ route('laporan.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
                <div>
                    <label for="dari" class="block text-sm font-semibold">Dari</label>
                    <input id="dari" name="dari" type="date" value="{{ $dari->format('Y-m-d') }}"
                           class="mt-1 rounded-xl border border-kopi-300 bg-white px-4 py-2.5 focus:border-kopi-700 focus:outline-none">
                </div>
                <div>
                    <label for="sampai" class="block text-sm font-semibold">Sampai</label>
                    <input id="sampai" name="sampai" type="date" value="{{ $sampai->format('Y-m-d') }}"
                           class="mt-1 rounded-xl border border-kopi-300 bg-white px-4 py-2.5 focus:border-kopi-700 focus:outline-none">
                </div>
                <x-tombol type="submit">Tampilkan</x-tombol>
            </form>

            <p class="mb-3 text-xs text-kopi-600">
                Memakai harga saat transaksi terjadi. Pesanan yang dibatalkan tidak dihitung.
                Penjualan = jumlah subtotal item (sebelum service dan pajak).
            </p>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-kopi-100 text-xs uppercase tracking-wide text-kopi-700">
                        <tr>
                            <th class="px-3 py-2">Menu</th>
                            <th class="px-3 py-2 text-right">Porsi terjual</th>
                            <th class="px-3 py-2 text-right">Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($penjualan as $p)
                            <tr class="border-t border-kopi-100">
                                <td class="px-3 py-2 font-semibold">{{ $p->nama_menu }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format((int) $p->porsi, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right">Rp {{ number_format((float) $p->penjualan, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-4 text-center text-kopi-600">Belum ada penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                    @if ($penjualan->isNotEmpty())
                        <tfoot>
                            <tr class="border-t-2 border-kopi-200 bg-kopi-100 font-bold">
                                <td class="px-3 py-2">Total</td>
                                <td class="px-3 py-2 text-right">{{ number_format((int) $penjualan->sum('porsi'), 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right">Rp {{ number_format((float) $penjualan->sum('penjualan'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </x-kartu>

        {{-- Jam ramai (opsional O4): jumlah pesanan per jam --}}
        <x-kartu judul="Jam Ramai">
            <p class="mb-3 text-xs text-kopi-600">
                Jumlah pesanan per jam pada periode di atas (jam saat pesanan dibuat).
                Pesanan yang dibatalkan tidak dihitung.
            </p>

            @php $terbanyak = $jamRamai->max() ?? 0; @endphp

            @forelse ($jamRamai as $jam => $jumlah)
                <div class="mb-2">
                    <x-batang :label="$jam . '.00 - ' . $jam . '.59'" :nilai="$jumlah" :maks="$terbanyak" />
                </div>
            @empty
                <p class="text-sm text-kopi-600">Belum ada pesanan pada periode ini.</p>
            @endforelse

            @if ($jamRamai->isNotEmpty())
                <p class="mt-3 text-sm">
                    Paling ramai: <span class="font-semibold">pukul {{ $jamRamai->search($terbanyak) }}.00</span>
                </p>
            @endif
        </x-kartu>

        {{-- 2. Bahan menipis --}}
        <x-kartu judul="Bahan Menipis">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-kopi-100">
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

        {{-- 3. Margin per menu --}}
        <x-kartu judul="Margin per Menu">
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-kopi-100">
                        <tr>
                            <th class="px-3 py-2">Menu</th>
                            <th class="px-3 py-2 text-right">Harga jual</th>
                            <th class="px-3 py-2 text-right">HPP</th>
                            <th class="px-3 py-2 text-right">Margin</th>
                            <th class="px-3 py-2 text-right">Margin %</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($margin as $m)
                            <tr class="border-t border-kopi-100">
                                <td class="px-3 py-2 font-semibold">{{ $m->nama }}</td>
                                <td class="px-3 py-2 text-right">Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                                @if ($m->punya_resep)
                                    <td class="px-3 py-2 text-right">Rp {{ number_format($m->hpp, 2, ',', '.') }}</td>
                                    <td class="px-3 py-2 text-right {{ $m->margin < 0 ? 'text-red-700' : '' }}">Rp {{ number_format($m->margin, 2, ',', '.') }}</td>
                                    <td class="px-3 py-2 text-right {{ $m->margin < 0 ? 'text-red-700' : '' }}">{{ number_format($m->persen, 1, ',', '.') }}%</td>
                                @else
                                    <td colspan="3" class="px-3 py-2 text-right text-kopi-600">Belum ada resep</td>
                                @endif
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-4 text-center text-kopi-600">Belum ada menu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-kartu>
    </div>
</x-layout.app>