<x-layout.app judul="Buat Pesanan">
    <form method="POST" action="{{ route('kasir.pesanan.store') }}" id="form-pesanan"
          class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        @csrf

        {{-- Kiri: pencarian, kategori, kartu menu --}}
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3">
                <input id="cari" type="search" placeholder="Cari menu..."
                       class="min-w-0 flex-1 rounded-full border border-kopi-300 bg-white px-5 py-2.5 focus:border-kopi-700 focus:outline-none focus:ring-2 focus:ring-kopi-200">
                <div id="kategori" class="flex flex-wrap gap-2"></div>
            </div>

            <div id="daftar-menu" class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-3"></div>

            <x-kartu redup class="mt-6">
                <p class="text-sm font-semibold">Keterangan label menu</p>
                <p class="mt-1 text-sm text-kopi-600">Tersedia = bahan cukup untuk minimal 1 porsi. Habis = bahan tidak cukup untuk 1 porsi, kartu nonaktif.
                    Klik kartu untuk memasukkan ke Pesanan Baru; kurangi atau hapus jumlah lewat Pesanan Baru.</p>
            </x-kartu>
        </div>

        {{-- Kanan: keranjang --}}
        <x-kartu judul="Pesanan Baru" class="h-fit">
            <div id="keranjang" class="space-y-3"></div>
            <p id="keranjang-kosong" class="text-sm text-kopi-600">Belum ada menu dipilih.</p>

            <div class="mt-5 space-y-4 border-t border-kopi-100 pt-4">
                <div>
                    <label for="nomor_meja" class="block text-sm font-semibold">Nomor Meja</label>
                    <select id="nomor_meja" name="nomor_meja"
                            class="mt-1 w-full rounded-xl border border-kopi-300 bg-white px-4 py-2.5">
                        @for ($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}" @selected((int) old('nomor_meja', 1) === $i)>Meja {{ $i }}</option>
                        @endfor
                    </select>
                </div>

                <div>
                    <p class="text-sm font-semibold">Metode Pembayaran</p>
                    <div class="mt-1 flex gap-6 text-sm">
                        <label class="flex items-center gap-2"><input type="radio" name="metode_pembayaran" value="Tunai" @checked(old('metode_pembayaran', 'Tunai') === 'Tunai')> Tunai</label>
                        <label class="flex items-center gap-2"><input type="radio" name="metode_pembayaran" value="QRIS" @checked(old('metode_pembayaran') === 'QRIS')> QRIS</label>
                    </div>
                </div>
            </div>

            <div class="mt-5 space-y-1 rounded-xl bg-kopi-100 p-4 text-sm">
                <div class="flex justify-between text-kopi-600"><span>Subtotal</span><span id="t-subtotal">Rp 0</span></div>
                <div class="flex justify-between text-kopi-600"><span>Service (5%)</span><span id="t-service">Rp 0</span></div>
                <div class="flex justify-between text-kopi-600"><span>Pajak (10%)</span><span id="t-pajak">Rp 0</span></div>
                <div class="flex justify-between text-lg font-bold"><span>Total</span><span id="t-total">Rp 0</span></div>
            </div>

            <x-tombol type="submit" id="tombol-simpan" ukuran="besar" class="mt-5 w-full" disabled>Simpan Pesanan</x-tombol>
            <p class="mt-2 text-xs text-kopi-600">Pesan ditolak bila stok bahan tidak cukup.</p>

            <div id="isian-jumlah"></div>
        </x-kartu>
    </form>

    {{-- Cetakan ikon untuk kartu menu (disalin oleh JavaScript) --}}
    <template id="ikon-minuman"><x-ikon nama="coffee" class="h-5 w-5" /></template>
    <template id="ikon-makanan"><x-ikon nama="utensils" class="h-5 w-5" /></template>

    <script>
        const MENU = @json($menu);                 // daftar menu dari server
        const KATEGORI = ['Semua', 'Minuman', 'Makanan'];
        const jumlah = {};                         // { id_menu: jumlah dipilih }
        let kategoriAktif = 'Semua';

        const rupiah = (n) => 'Rp ' + new Intl.NumberFormat('id-ID').format(n);
        const bulat2 = (n) => Math.round(n * 100) / 100;
        const el = (id) => document.getElementById(id);

        function buat(tag, kelas, teks) {
            const e = document.createElement(tag);
            if (kelas) e.className = kelas;
            if (teks !== undefined) e.textContent = teks;   // textContent: aman dari HTML sisipan
            return e;
        }

        // Salin ikon sesuai kategori menu
        function ikonKategori(kategori) {
            const cetakan = el(kategori === 'Makanan' ? 'ikon-makanan' : 'ikon-minuman');
            return cetakan.content.firstElementChild.cloneNode(true);
        }

        function gambarKategori() {
            const kotak = el('kategori');
            kotak.replaceChildren();
            KATEGORI.forEach((k) => {
                const aktif = k === kategoriAktif;
                const t = buat('button',
                    'rounded-full border border-kopi-900 px-4 py-1.5 text-sm font-semibold ' +
                    (aktif ? 'bg-kopi-900 text-white' : 'bg-white text-kopi-900 hover:bg-kopi-100'), k);
                t.type = 'button';
                t.onclick = () => { kategoriAktif = k; gambarKategori(); gambarMenu(); };
                kotak.appendChild(t);
            });
        }

        function gambarMenu() {
            const kata = el('cari').value.trim().toLowerCase();
            const kotak = el('daftar-menu');
            kotak.replaceChildren();

            MENU.filter((m) => (kategoriAktif === 'Semua' || m.kategori === kategoriAktif)
                            && m.nama.toLowerCase().includes(kata))
                .forEach((m) => {
                    const dipilih = jumlah[m.id] || 0;
                    const habis = !m.tersedia;   // bahan tidak cukup untuk 1 porsi (atau belum ada resep)

                    const kartu = buat('div', 'relative rounded-2xl border p-4 transition ' +
                        (habis ? 'cursor-not-allowed border-dashed border-kopi-300 bg-kopi-100 opacity-60'
                               : 'cursor-pointer ' + (dipilih > 0 ? 'border-2 border-kopi-900 bg-white'
                                                                 : 'border-kopi-200 bg-white hover:border-kopi-700')));

                    const chip = buat('span', 'flex h-10 w-10 items-center justify-center rounded-xl ' +
                        (dipilih > 0 ? 'bg-kopi-900 text-white' : 'bg-kopi-100 text-kopi-700'));
                    chip.appendChild(ikonKategori(m.kategori));
                    kartu.appendChild(chip);

                    if (dipilih > 0) {
                        kartu.appendChild(buat('span', 'absolute right-3 top-3 rounded-full bg-kopi-900 px-2.5 py-0.5 text-xs font-bold text-white', 'x' + dipilih));
                    }

                    kartu.appendChild(buat('p', 'mt-3 font-semibold', m.nama));
                    kartu.appendChild(buat('p', 'text-sm text-kopi-600', rupiah(m.harga)));
                    kartu.appendChild(buat('span', 'mt-3 inline-block rounded-full px-3 py-0.5 text-xs font-semibold ' +
                        (habis ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'),
                        habis ? 'Habis' : 'Tersedia'));

                    kartu.onclick = () => { if (!habis) { jumlah[m.id] = dipilih + 1; segarkan(); } };
                    kotak.appendChild(kartu);
                });
        }

        function gambarKeranjang() {
            const kotak = el('keranjang');
            const isian = el('isian-jumlah');
            kotak.replaceChildren();
            isian.replaceChildren();
            let subtotal = 0;
            let ada = false;

            MENU.forEach((m) => {
                const n = jumlah[m.id] || 0;
                if (n <= 0) return;
                ada = true;
                subtotal += n * m.harga;

                const baris = buat('div', 'rounded-xl bg-kopi-50 px-3 py-2');
                const atas = buat('div', 'flex justify-between text-sm');
                atas.appendChild(buat('span', 'font-semibold', m.nama));
                atas.appendChild(buat('span', '', rupiah(n * m.harga)));
                const bawah = buat('div', 'mt-2 flex items-center justify-between');
                const atur = buat('div', 'flex items-center gap-2');

                const kurang = buat('button', 'h-7 w-7 rounded-full border border-kopi-900 font-bold hover:bg-kopi-100', '-');
                kurang.type = 'button';
                kurang.onclick = () => { jumlah[m.id] = n - 1; segarkan(); };
                const tambah = buat('button', 'h-7 w-7 rounded-full bg-kopi-900 font-bold text-white hover:bg-kopi-800', '+');
                tambah.type = 'button';
                tambah.onclick = () => { jumlah[m.id] = n + 1; segarkan(); };
                atur.append(kurang, buat('span', 'w-6 text-center text-sm', String(n)), tambah);

                const hapus = buat('button', 'text-xs font-semibold text-kopi-700 hover:underline', 'Hapus');
                hapus.type = 'button';
                hapus.onclick = () => { jumlah[m.id] = 0; segarkan(); };

                bawah.append(atur, hapus);
                baris.append(atas, bawah);
                kotak.appendChild(baris);

                // Isian tersembunyi yang dikirim ke server: jumlah[id_menu] = n
                const h = document.createElement('input');
                h.type = 'hidden'; h.name = 'jumlah[' + m.id + ']'; h.value = n;
                isian.appendChild(h);
            });

            // Pratinjau biaya (rumus sama dengan server: service 5%, pajak 10% dari subtotal+service)
            const service = bulat2(subtotal * 0.05);
            const pajak = bulat2((subtotal + service) * 0.10);
            el('t-subtotal').textContent = rupiah(subtotal);
            el('t-service').textContent = rupiah(service);
            el('t-pajak').textContent = rupiah(pajak);
            el('t-total').textContent = rupiah(bulat2(subtotal + service + pajak));

            el('keranjang-kosong').hidden = ada;
            el('tombol-simpan').disabled = !ada;
        }

        function segarkan() { gambarMenu(); gambarKeranjang(); }

        el('cari').addEventListener('input', gambarMenu);
        gambarKategori();
        segarkan();
    </script>
</x-layout.app>