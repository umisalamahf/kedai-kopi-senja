<x-layout.app judul="Buat Pesanan">
    <form method="POST" action="{{ route('kasir.pesanan.store') }}" id="form-pesanan"
          class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        @csrf

        {{-- Kiri: pencarian, kategori, kartu menu --}}
        <div class="min-w-0">
            <div class="flex flex-wrap items-center gap-3">
                <input id="cari" type="search" placeholder="Cari menu..."
                       class="min-w-0 flex-1 rounded-lg border border-kopi-300 bg-white px-3 py-2 focus:border-kopi-700 focus:outline-none">
                <div id="kategori" class="flex flex-wrap gap-2"></div>
            </div>

            <div id="daftar-menu" class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-3"></div>

            <x-kartu redup class="mt-6">
                <p class="text-sm font-semibold">Badge angka = stok ready menu</p>
                <p class="mt-1 text-sm text-kopi-600">Klik kartu menu sekali: masuk ke Pesanan Baru dan angka badge berkurang 1.
                    Hapus atau kurangi jumlah di Pesanan Baru: badge bertambah lagi. Badge 0 = kartu nonaktif.</p>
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
                            class="mt-1 w-full rounded-lg border border-kopi-300 bg-white px-3 py-2">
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

            <div class="mt-5 space-y-1 border-t border-kopi-100 pt-4 text-sm">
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

    <script>
        const MENU = @json($menu);                 // daftar menu dari server
        const KATEGORI = ['Semua', 'Kopi', 'Non-Kopi', 'Makanan'];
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

        function gambarKategori() {
            const kotak = el('kategori');
            kotak.replaceChildren();
            KATEGORI.forEach((k) => {
                const aktif = k === kategoriAktif;
                const t = buat('button',
                    'rounded-full border border-kopi-900 px-4 py-1 text-sm font-semibold ' +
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
                    const sisa = m.porsi - dipilih;
                    const habis = m.porsi <= 0;

                    const kartu = buat('div', 'relative cursor-pointer rounded-xl border p-3 transition ' +
                        (habis ? 'cursor-not-allowed border-dashed border-kopi-300 bg-kopi-50 opacity-60'
                               : (dipilih > 0 ? 'border-2 border-kopi-900 bg-white' : 'border-kopi-300 bg-white hover:border-kopi-700')));

                    // Gambar (atau kotak kosong bila belum ada foto)
                    const gambar = buat('div', 'relative h-24 overflow-hidden rounded-lg bg-kopi-100');
                    if (m.foto) {
                        const img = buat('img', 'h-full w-full object-cover');
                        img.src = m.foto; img.alt = m.nama;
                        gambar.appendChild(img);
                    }
                    if (dipilih > 0) gambar.appendChild(buat('span', 'absolute left-2 top-2 rounded-full border border-kopi-900 bg-white px-2 text-xs font-bold', 'x' + dipilih));
                    gambar.appendChild(buat('span', 'absolute right-2 top-2 flex h-8 min-w-8 items-center justify-center rounded-full px-1 text-sm font-bold ' +
                        (habis ? 'border border-kopi-400 bg-white text-kopi-600' : 'bg-kopi-900 text-white'), String(Math.max(sisa, 0))));

                    kartu.appendChild(gambar);
                    kartu.appendChild(buat('p', 'mt-3 font-semibold', m.nama));
                    kartu.appendChild(buat('p', 'text-sm text-kopi-600', rupiah(m.harga)));
                    kartu.appendChild(buat('p', 'mt-2 text-xs text-kopi-600',
                        habis ? 'Stok habis - tidak bisa dipilih' : (dipilih > 0 ? 'Klik lagi untuk +1' : 'Klik kartu untuk +1') + ' | Ready ' + Math.max(sisa, 0)));

                    kartu.onclick = () => { if (!habis && sisa > 0) { jumlah[m.id] = dipilih + 1; segarkan(); } };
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

                const baris = buat('div');
                const atas = buat('div', 'flex justify-between text-sm');
                atas.appendChild(buat('span', 'font-semibold', m.nama));
                atas.appendChild(buat('span', '', rupiah(n * m.harga)));
                const bawah = buat('div', 'mt-1 flex items-center justify-between');
                const atur = buat('div', 'flex items-center gap-2');

                const kurang = buat('button', 'h-7 w-7 rounded border border-kopi-900 font-bold', '-');
                kurang.type = 'button';
                kurang.onclick = () => { jumlah[m.id] = n - 1; segarkan(); };
                const tambah = buat('button', 'h-7 w-7 rounded bg-kopi-900 font-bold text-white', '+');
                tambah.type = 'button';
                tambah.onclick = () => { if (n < m.porsi) { jumlah[m.id] = n + 1; segarkan(); } };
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
