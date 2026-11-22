# Kedai Kopi Senja

UKK RPL 2026/2027, Soal 3 Varian C (Kafe). Dikerjakan oleh Umi Salamah Febriyani.

## 1. Ringkasan

Kedai Kopi Senja adalah sistem untuk Kak Rani, pemilik kafe dengan satu outlet. Sebelumnya pesanan ditulis di kertas, stok bahan baru dihitung setelah kedai tutup, sehingga pelanggan bisa memesan menu yang bahannya ternyata habis. Harga bahan juga berubah tiap minggu, jadi Kak Rani tidak tahu menu mana yang benar-benar untung.

Pengguna web desktop adalah **Kasir** (membuat pesanan, mengubah status, membatalkan, mereset password pelanggan) dan **Manajer** (mengelola bahan, menu, resep, batas minimum, stok masuk, melihat laporan). Pelanggan seharusnya memakai APK, tetapi APK tidak saya kerjakan (lihat bagian 9); API untuk pelanggan sudah tersedia.

Alur kerjanya: Manajer mengisi bahan, menu, dan resep (satu menu terdiri dari beberapa bahan dengan takaran). Saat Kasir membuat pesanan, sistem menjumlahkan kebutuhan bahan dari semua item, menolak pesanan bila ada bahan yang kurang, lalu memotong stok sesuai resep. Pesanan berjalan Baru, Diproses, Selesai. Bila dibatalkan saat masih Baru, stok kembali. Struk memuat subtotal, service 5%, pajak 10%, dan total. Harga bahan diambil dari layanan Supplier dan dipakai untuk menghitung HPP serta margin tiap menu.

## 2. Teknologi

| Bagian | Teknologi | Alasan singkat |
|---|---|---|
| Server dan tampilan web | PHP 8.2, Laravel 12 (satu proyek, monolith) | Saya sudah mengenal Laravel; validasi, hak akses, dan migrasi tersedia bawaan |
| Database | MySQL (lewat XAMPP) | Database relasional dengan foreign key dan constraint unik |
| Tampilan | Blade, Tailwind CSS (build dengan Vite), ikon SVG Lucide | Tampilan web desktop, tanpa library tambahan yang butuh internet |
| Login API | Laravel Sanctum (token) | Dipakai untuk API pelanggan |
| APK | Tidak dibuat | Lihat bagian 9 |

## 3. Cara menjalankan server

Langkah ini ditulis untuk **Windows 10/11 dengan XAMPP** (PHP 8.2 dan MySQL aktif). Prasyarat: Git, Composer, Node.js 18 atau lebih baru.

```powershell
# 1. Ambil kode
git clone <alamat-repositori> kedai-kopi-senja
cd kedai-kopi-senja

# 2. Pasang paket
composer install
npm install

# 3. Siapkan konfigurasi
Copy-Item .env.example .env
php artisan key:generate
```

4. Buka `.env`, lalu ubah bagian database dan Supplier:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kedai_kopi_senja
DB_USERNAME=root
DB_PASSWORD=

SUPPLIER_API_URL=https://ukksmkn1katapang.next-it.co.id/kafe
SUPPLIER_API_KEY=lVWMc6V2SXhkeXjRMioax61WUuRhy2VW
```
5. Nyalakan MySQL di XAMPP, lalu buat database kosong `kedai_kopi_senja` (lewat phpMyAdmin, collation `utf8mb4_unicode_ci`).

```powershell
# 6. Buat tabel dan akun staf (Kasir dan Manajer)
php artisan migrate --seed

# 7. Impor data awal klien (bahan, menu, resep dari CSV)
php artisan kafe:impor-csv

# 8. Ambil harga terbaru dari Supplier (boleh gagal; harga dari CSV tetap dipakai)
php artisan kafe:perbarui-harga

# 9. Seeder data demo (stok Susu UHT menjadi 0,3 liter). Jalankan SETELAH impor CSV.
php artisan db:seed --class=DemoSeeder

# 10. Bangun tampilan dan jalankan server
npm run build
php artisan serve
```
Buka `http://127.0.0.1:8000`. Seeder demo aman dijalankan berulang kali karena hasilnya selalu sama (stok diisi dengan nilai pasti, bukan ditambah).

Untuk membuktikan fallback Supplier: ubah `SUPPLIER_API_KEY` atau `SUPPLIER_API_URL` di `.env` menjadi salah, jalankan `php artisan config:clear`, restart server, lalu klik **Perbarui harga dari Supplier** di halaman HPP & Margin. Sistem tetap berjalan memakai harga terakhir dan menampilkan tanggalnya.

## 4. Cara memasang APK

Tidak ada APK yang dikumpulkan, jadi folder `/apk` tidak ada. Bagian ini tidak berlaku.

API untuk aplikasi pelanggan sudah ada di server (`routes/api.php`): `POST /api/daftar`, `POST /api/login`, `GET /api/saya`, `POST /api/logout`, `POST /api/ganti-password`, `GET /api/menu`, `POST /api/pesanan`, `GET /api/pesanan`, `GET /api/pesanan/{id}`. Aplikasi yang memakainya harus memanggil alamat IP laptop di jaringan yang sama (misalnya `http://192.168.1.10:8000/api`), bukan `localhost`, dan server dijalankan dengan `php artisan serve --host=0.0.0.0`.

## 5. Akun uji

Password di bawah ini hanya untuk pengujian.

| Peran | Username | Password | Halaman awal |
|---|---|---|---|
| Manajer | `manajer` | `manajer12345` | Kelola Bahan |
| Kasir | `kasir` | `kasir12345` | Daftar Pesanan |
| Pelanggan (APK) | Tidak ada akun, karena APK tidak dibuat | | |

Akun pelanggan untuk menguji API bisa dibuat lewat `POST /api/daftar` dengan isi `nomor_hp` (diawali 08, 10 sampai 13 digit), `password` (minimal 8 karakter), dan `nama` (boleh kosong).

## 6. Letak berkas

| Isi | Letak |
|---|---|
| Migrasi | `database/migrations/` |
| Data awal CSV (apa adanya dari klien) | `database/data/awal/` (`bahan.csv`, `menu.csv`, `resep.csv`) |
| Impor data awal | perintah `php artisan kafe:impor-csv` (`app/Console/Commands/`), logikanya di `app/Services/ImporDataAwal.php` |
| Seeder akun staf | `database/seeders/StaffSeeder.php` (jalan lewat `php artisan migrate --seed`) |
| Seeder data demo | `database/seeders/DemoSeeder.php`, datanya di `database/data/seeder/seed_stok_demo.csv` |
| Integrasi Supplier | `app/Services/SupplierClient.php`, `app/Services/HargaBahanService.php`, perintah `php artisan kafe:perbarui-harga` |
| Logika pesanan, stok, dan biaya | `app/Services/PesananService.php`, `app/Support/Biaya.php` |
| ERD | `docs/erd/` |
| Class diagram UML | `docs/uml/` |

Perintah seeder data demo:
```powershell
php artisan db:seed --class=DemoSeeder
```
Bahan yang disiapkan seeder ini hanya satu: stok **Susu UHT menjadi 0,3 liter (300 ml)**. Seeder tidak menghapus data hasil impor dan tidak membuat pesanan.

## 7. Keputusan Anda

**Format nomor HP.** Hanya angka, diawali `08`, panjang 10 sampai 13 digit, dan tidak boleh sama dengan akun lain. Nomor yang berisi huruf atau kurang dari 10 digit ditolak.

**Pencocokan nama bahan salah ketik di `resep.csv`.** Nama dirapikan dulu (huruf kecil, spasi di pinggir dibuang). Bila sama persis, langsung dipakai. Bila tidak, dicari nama bahan paling mirip memakai jarak Levenshtein, dan dipakai hanya jika pilihan terbaiknya tunggal (tidak seri) dan jaraknya tidak lebih dari 15% panjang nama. Selain itu bahan dianggap tidak terdaftar dan **tidak diimpor**. Hasilnya: "Biji kopi arabica" dicocokkan ke "Biji kopi arabika", sedangkan "Susu oat" dan "Sirup vanila" dilewati. Daftar yang dicocokkan dan dilewati ditampilkan saat perintah impor selesai.

**Data awal yang belum rapi.** Satuan bahan di CSV bercampur (kg, g, liter, ml, pcs). Saat impor, semua dinormalkan ke satuan dasar: kg menjadi g dan liter menjadi ml (dikali 1000), stok awal dan harga ikut dikonversi (misalnya 5 kg menjadi 5.000 g, Rp180.000 per kg menjadi Rp180 per g). Sesudah impor semua bahan bersatuan g, ml, atau pcs. Batas minimum awal setiap bahan adalah 0. Impor ulang tidak mereset stok bahan yang sudah ada. Nama bahan juga dijaga unik tanpa peduli huruf besar/kecil dan spasi di pinggir.

**Perubahan harga jual tidak mengubah transaksi lama.** Saat pesanan dibuat, harga jual tiap item disalin ke `detail_pesanan` (harga satuan dan subtotal), dan subtotal, service, pajak, serta total disimpan di tabel `pesanan`. Struk dan laporan membaca angka tersimpan itu, bukan harga menu yang berlaku sekarang. Harga bahan dan HPP sengaja tidak termasuk aturan ini.

**Pembulatan dan biaya.** Service 5% dari subtotal, lalu pajak 10% dari (subtotal + service), dibulatkan dua desimal.

**Stok dan satuan.** Stok bahan dan takaran resep dihitung dalam satuan dasar. Pesanan memotong stok sebesar takaran × jumlah porsi, dan jumlah yang terpotong dicatat di `pemakaian_bahan` supaya pembatalan mengembalikan stok persis sebesar itu.

**Menu tanpa resep.** Tampil Habis dan tidak bisa dipesan oleh Kasir.

**Password sementara.** Saat Kasir mereset password pelanggan, sistem membuat password acak 8 karakter dan menandai akun wajib ganti password pada login berikutnya.

**Batas minimum.** Diatur Manajer per bahan, dalam satuan dasar, lewat tombol Ubah di halaman Kelola Bahan. Bahan dianggap menipis bila stoknya sama dengan atau kurang dari batas minimum.

**Fitur opsional.** Pada laporan jam ramai, pesanan yang dibatalkan tidak dihitung, jam diambil dari waktu pesanan dibuat, dan periodenya mengikuti filter laporan penjualan. Pada penyesuaian stok, jumlah bahan rusak tidak boleh melebihi stok, opname mengganti stok dengan hasil hitung fisik, dan alasan wajib diisi minimal 3 karakter.

## 8. Lembar self-check

| No | Butir penerimaan | Klaim | Langkah uji singkat |
|---|---|---|---|
| 1 | Kelola bahan, menu (bisa dinonaktifkan), resep (multi bahan, takaran) | Ya | Tambah bahan (satuan g, ml, atau pcs); nama `SUSU UHT` ditolak karena sudah ada. Tambah menu, isi resep dengan dua bahan dan takaran, nonaktifkan lalu aktifkan lagi |
| 2 | Stok masuk; batas minimum per bahan dan daftar bahan menipis mengikutinya | Ya | Stok Masuk: catat pembelian, stok bertambah. Kelola Bahan, Ubah: isi batas minimum sama dengan stok, bahan muncul di daftar Bahan Menipis; turunkan batas, bahan hilang dari daftar |
| 3 | Pesanan multi item; stok berkurang sesuai resep × porsi; menu tanpa resep atau nonaktif tidak bisa dipesan | Ya | Kasir buat pesanan Americano 2 + Espresso 1: biji kopi arabika turun 54 g, es batu turun 240 g, gelas 16 oz turun 2, gelas 12 oz turun 1. Menu tanpa resep atau nonaktif tidak bisa dipilih |
| 4 | Pesanan ditolak bila bahan tidak cukup; kebutuhan gabungan dihitung benar (inti) | Ya | Setelah DemoSeeder (susu 300 ml): pesan Latte 2 + Cappuccino 1 (butuh 450 ml). Ditolak dengan bahan kurang disebut, stok tidak berubah. Latte 2 saja (300 ml) berhasil |
| 5 | Menu otomatis Habis bila bahan tidak cukup untuk 1 porsi | Ya | Setelah Latte 2 berhasil, susu 0: semua menu berbahan susu berlabel Habis di Buat Pesanan dan Kelola Menu |
| 6 | Status berjenjang, loncat ditolak; batal hanya saat Baru, hanya oleh Kasir, stok kembali | Ya | Baru, Diproses, Selesai. Ubah nilai status lewat Inspect agar loncat: ditolak. Batalkan pesanan Baru: stok susu kembali. Pesanan Diproses: tombol batal nonaktif. Manajer membuka halaman pesanan: ditolak |
| 7 | Struk: subtotal, service 5%, pajak 10% (urutan benar), total; struk lama tidak berubah bila harga menu diubah (inti) | Ya | Americano 1 + Cappuccino 1: subtotal Rp50.000, service Rp2.500, pajak Rp5.250, total Rp57.750. Ubah harga Americano, buka lagi struk lama: angkanya tetap |
| 8 | HPP dan margin per menu dari resep | Ya | HPP & Margin, Espresso (18 g arabika + 1 gelas 12 oz + 1 tutup gelas): HPP Rp3.931,20 dan margin Rp14.068,80 (harga bahan per 01/11/2026), sama dengan hitungan manual dari harga di Kelola Bahan |
| 9 | Laporan; hak akses (juga lewat alamat langsung); Kasir tanpa resep/HPP/margin; Manajer tidak membuat atau mengubah status pesanan | Ya | Laporan: penjualan per menu (ganti periode), bahan menipis; margin di HPP & Margin. Kasir membuka `/bahan`, `/menu`, `/resep`, `/stok`, `/margin`, `/laporan`: ditolak. Kasir melihat kode sumber halaman pesanan: tidak ada resep, HPP, margin. Manajer membuka `/kasir/pesanan/baru`: ditolak |
| 10 | Data awal CSV: satuan dinormalkan, nama salah ketik dicocokkan, bahan tidak dikenal tidak diimpor, batas minimum awal 0 | Ya | Setelah `kafe:impor-csv`: 20 bahan, semua bersatuan g/ml/pcs; "arabica" menjadi "arabika"; Latte tanpa Susu oat, Mocha tanpa Sirup vanila; batas minimum semua 0 |
| 11 | Integrasi Supplier (API key), fallback harga terakhir dan tanggal | Ya | Klik Perbarui harga: sukses dan tanggal tampil. Ubah `SUPPLIER_API_KEY` jadi salah, ulangi: pesan gagal berisi tanggal harga terakhir, harga tidak berubah |
| 12 | Akun pelanggan lengkap (APK) | Tidak | APK tidak dikerjakan |
| 13 | Pelanggan (APK) memesan dengan memilih nomor meja | Tidak | APK tidak dikerjakan |
| 14 | Pelanggan (APK) memantau status dan struk pesanannya | Tidak | APK tidak dikerjakan |

**Fitur opsional yang dikerjakan:**

| No | Fitur | Dikerjakan |
|---|---|---|
| O1 | Ukuran Reguler dan Large | Tidak |
| O2 | Promo happy hour | Tidak |
| O3 | Penyesuaian stok (bahan rusak atau opname, alasan wajib): menu **Penyesuaian Stok** | Ya |
| O4 | Laporan jam ramai: kartu **Jam Ramai** di halaman Laporan | Ya |
| O5 | Reset password lewat email | Tidak |

## 9. Belum selesai / keterbatasan

- **APK tidak dikerjakan**, sehingga butir 12, 13, dan 14 saya isi Tidak dan folder `/apk` tidak ada. Saya sempat mulai membuat aplikasi dengan Ionic (Vue), tetapi saya hentikan karena tidak sempat memahaminya dengan baik, dan hasilnya tidak ikut dikumpulkan. API untuk pelanggan (login, daftar, ganti password, menu, pesanan) sudah ada di server dan saya coba lewat PowerShell, tetapi belum diuji dari aplikasi sungguhan.
- Tampilan web hanya untuk layar desktop (sesuai soal).
- Kolom `faktor_dasar` di tabel `bahan` sekarang selalu bernilai 1 karena satuan sudah dinormalkan saat impor. Kolom itu sisa rancangan awal dan tidak mengganggu perhitungan.
- Bahan "Susu oat" dan "Sirup vanila" tidak ada di `bahan.csv`, sehingga baris resepnya tidak diimpor, sesuai aturan soal.

## 10. Referensi dan Bantuan

**AI.** Saya memakai Claude (Anthropic) sebagai asisten. Bagian yang dibantu:
- Membaca soal, memeriksa kode yang sudah ada terhadap aturan soal, dan menyusun daftar yang perlu dihapus atau diperbaiki.
- Menulis sebagian besar kode yang saya salin per bagian lalu saya commit per fitur: pemotongan stok dan pesanan, hitung biaya, HPP dan margin, ubah bahan, badge Habis, penyesuaian stok (O3), laporan jam ramai (O4), API untuk pelanggan, serta perubahan tampilan.
- Membuat panduan uji butir 1 sampai 11, gambar ERD, class diagram (PlantUML), dan draf README ini.

**Yang saya lakukan sendiri.** Saya menjalankan dan menguji semua butir 1 sampai 11 di komputer saya, menentukan keputusan seperti menghapus halaman Batas Minimum, membatasi satuan bahan baru menjadi g, ml, dan pcs, mengarahkan Manajer ke Kelola Bahan setelah login, memilih fitur opsional O3 dan O4, memilih tema warna dan tampilan login, dan memutuskan tidak membuat APK. Beberapa kode sempat tidak jalan di komputer saya (misalnya konstanta satuan yang belum ada dan migrasi ganda) dan saya perbaiki lewat pesan error yang muncul.

**Sumber lain.** Dokumentasi resmi Laravel dan Tailwind CSS, ikon Lucide (lisensi terbuka), PlantUML dan Visual Paradigm untuk diagram, serta XAMPP untuk PHP dan MySQL.
