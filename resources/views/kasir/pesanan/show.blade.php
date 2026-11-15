<x-layout.app :judul="'Struk Pesanan'">
    <div class="mx-auto max-w-sm">
        <x-kartu>
            <div class="text-center">
                <h2 class="text-xl font-bold uppercase">Kedai Kopi Senja</h2>
                <p class="text-sm text-kopi-600">Struk Pesanan</p>
            </div>

            <dl class="mt-4 space-y-1 border-t border-dashed border-kopi-400 pt-4 text-sm">
                <div class="flex justify-between"><dt class="text-kopi-600">No. Pesanan</dt><dd class="font-bold">#{{ $pesanan->nomor }}</dd></div>
                <div class="flex justify-between"><dt class="text-kopi-600">Tanggal</dt><dd class="font-semibold">{{ $pesanan->tanggal->format('d/m/Y H:i') }}</dd></div>
                <div class="flex justify-between"><dt class="text-kopi-600">Nomor Meja</dt><dd class="font-semibold">{{ $pesanan->nomor_meja }}</dd></div>
                <div class="flex justify-between"><dt class="text-kopi-600">Sumber</dt><dd class="font-semibold">{{ $pesanan->sumber_pesanan }}</dd></div>
                <div class="flex justify-between"><dt class="text-kopi-600">Pembayaran</dt><dd class="font-semibold">{{ $pesanan->metode_pembayaran }}</dd></div>
                <div class="flex justify-between"><dt class="text-kopi-600">Status</dt><dd class="font-semibold">{{ $pesanan->status }}</dd></div>
            </dl>

            <div class="mt-4 space-y-3 border-t border-dashed border-kopi-400 pt-4 text-sm">
                @foreach ($pesanan->detail as $d)
                    <div>
                        <p class="font-semibold">{{ $d->menu->nama_menu }}</p>
                        <div class="flex justify-between text-kopi-600">
                            <span>{{ $d->jumlah }} x Rp {{ number_format((float) $d->harga_satuan, 0, ',', '.') }}</span>
                            <span class="text-kopi-900">Rp {{ number_format((float) $d->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 space-y-1 border-t border-dashed border-kopi-400 pt-4 text-sm">
                <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format((float) $pesanan->subtotal, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Service (5%)</span><span>Rp {{ number_format((float) $pesanan->service_charge, 0, ',', '.') }}</span></div>
                <div class="flex justify-between"><span>Pajak (10%)</span><span>Rp {{ number_format((float) $pesanan->pajak, 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-base font-bold"><span>TOTAL</span><span>Rp {{ number_format((float) $pesanan->total_harga, 0, ',', '.') }}</span></div>
            </div>

            <p class="mt-6 text-center text-xs text-kopi-600">Harga disalin saat transaksi</p>

            <div class="mt-6 grid grid-cols-2 gap-3 print:hidden">
                <x-tombol varian="garis" href="{{ route('kasir.pesanan.index') }}">Kembali</x-tombol>
                <x-tombol onclick="window.print()">Cetak Struk</x-tombol>
            </div>
        </x-kartu>
    </div>
</x-layout.app>
