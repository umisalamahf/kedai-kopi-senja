# ☕ Kedai Kopi Senja

Sistem informasi manajemen kedai kopi berbasis web untuk Ujian Kompetensi Keahlian (UKK) Rekayasa Perangkat Lunak (RPL).

---

## 1. Ringkasan

**Kedai Kopi Senja** adalah sistem informasi yang dibangun untuk membantu **Kak Rani**, pemilik kedai, mengelola operasional hariannya: pencatatan penjualan, pengelolaan menu, pemantauan stok bahan baku, dan pembuatan laporan. Sebelumnya, pencatatan dilakukan secara manual sehingga rawan salah hitung dan stok bahan sulit dipantau.

### Pengguna Sistem

| Peran | Hak Akses Utama |
|-------|-----------------|
| **Manajer** (Kak Rani) | Mengelola menu, bahan baku, dan stok; melakukan penyesuaian stok; melihat laporan penjualan dan laporan jam ramai; mengimpor data CSV. |
| **Kasir** | Mencatat transaksi penjualan dan melihat ketersediaan menu. |

### Alur Kerja Web

1. Pengguna membuka aplikasi lalu **login** menggunakan akun masing-masing.
2. Sistem mengarahkan pengguna ke dashboard sesuai perannya (Manajer atau Kasir).
3. **Kasir** memilih menu, memasukkan jumlah pesanan, lalu menyimpan transaksi.
4. Saat transaksi disimpan, **stok bahan baku berkurang otomatis** sesuai resep menu.
5. **Manajer** memantau stok, melakukan penyesuaian stok bila ada selisih (barang rusak, hilang, atau hasil stok opname), dan meninjau laporan penjualan serta jam ramai.
6. Data awal (menu, bahan, dan lainnya) dapat dimuat dari berkas CSV dan diproses melalui tahap pembersihan data.

---

## 2. Teknologi

| Teknologi | Versi | Alasan Pemilihan |
|-----------|-------|------------------|
| **Laravel** | 12 | Framework PHP yang rapi dan terstruktur (MVC), dilengkapi migrasi, seeder, autentikasi, validasi, dan Eloquent ORM sehingga pengembangan lebih cepat dan mudah dirawat. |
| **PHP** | 8.2 | Versi yang didukung penuh oleh Laravel 12, dengan fitur bahasa modern dan performa yang baik. |
| **MySQL / MariaDB** | - | Basis data relasional yang stabil dan umum dipakai, cocok untuk data transaksi, stok, dan relasi antartabel. Mudah dijalankan lewat XAMPP/Laragon di Windows. |
| **Tailwind CSS** | - | Framework CSS utility-first yang membuat antarmuka responsif dan konsisten tanpa menulis banyak CSS kustom. |

---

## 3. Cara Menjalankan Server

Panduan ini untuk lingkungan **Windows**.

### Prasyarat

- PHP 8.2 atau lebih baru
- Composer
- MySQL/MariaDB (misalnya lewat XAMPP atau Laragon)
- Node.js dan npm (untuk membangun aset Tailwind CSS)

### Langkah-langkah

1. **Masuk ke folder proyek**
   ```bash
   cd kedai-kopi-senja
   ```

2. **Salin berkas environment**
   ```bash
   cp .env.example .env
   ```
   > Di Command Prompt (CMD) gunakan: `copy .env.example .env`. Perintah `cp` berjalan di PowerShell atau Git Bash.

3. **Buat database kosong** (misalnya bernama `kedai_kopi_senja`) di MySQL/MariaDB, lalu sesuaikan pengaturan di berkas `.env`:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=kedai_kopi_senja
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Pasang dependensi PHP**
   ```bash
   composer install
   ```

5. **Buat application key**
   ```bash
   php artisan key:generate
   ```

6. **Jalankan migrasi dan seeder**
   ```bash
   php artisan migrate --seed
   ```

7. **Pasang dan bangun aset front-end (Tailwind CSS)**
   ```bash
   npm install
   npm run build
   ```

8. **Jalankan server**
   ```bash
   php artisan serve
   ```

9. Buka **http://127.0.0.1:8000** di peramban.

---

## 4. Cara Memasang APK

> **Catatan jujur:** Bagian ini **tidak dikerjakan**. Fokus pengembangan dialihkan sepenuhnya ke **sistem berbasis Web**, sehingga tidak tersedia berkas APK maupun panduan pemasangannya.

---

## 5. Akun Uji

Gunakan akun berikut untuk mencoba sistem setelah menjalankan `php artisan migrate --seed`.

| Peran | Email / Username | Kata Sandi |
|-------|------------------|------------|
| Manajer | `manajer` | `manajer12345` |
| Kasir | `kasir` | `kasir12345` |

> ⚠️ Akun di atas hanya untuk keperluan pengujian dan dibuat otomatis oleh seeder.

---

## 6. Letak Berkas

| Komponen | Lokasi | Perintah Menjalankan |
|----------|--------|----------------------|
| Migrasi (struktur tabel) | `database/migrations/` | `php artisan migrate` |
| Seeder (data awal & akun uji) | `database/seeders/` | `php artisan db:seed` |
| Migrasi + seeder sekaligus | - | `php artisan migrate --seed` |
| Reset ulang database | - | `php artisan migrate:fresh --seed` |

---

## 7. Keputusan Anda

### Penanganan Data CSV

- Data awal dimuat dari berkas **CSV** dan dibaca baris demi baris oleh proses impor/seeder.
- Setiap baris divalidasi sebelum disimpan (kolom wajib terisi, tipe data sesuai, nilai angka tidak negatif).
- Baris yang tidak valid **dilewati dan dicatat**, sehingga satu baris yang rusak tidak menggagalkan seluruh proses impor.

### Pembersihan Data

- Menghapus spasi berlebih di awal/akhir teks dan menyeragamkan huruf besar/kecil pada nama menu dan bahan.
- Menghapus data duplikat (misalnya nama bahan yang sama dengan penulisan berbeda).
- Menyeragamkan format angka dan tanggal agar konsisten saat disimpan ke database.
- Menangani nilai kosong atau tidak masuk akal dengan nilai bawaan yang aman atau dengan melewati baris tersebut.

### Normalisasi Satuan Bahan

- Satuan bahan yang beragam (misalnya `kg`, `gram`, `gr`, `liter`, `ml`) **diseragamkan ke satuan dasar**: massa ke **gram** dan volume ke **mililiter (ml)**.
- Contoh: `1 kg` menjadi `1000 gram`, dan `1 liter` menjadi `1000 ml`.
- Dengan satuan dasar yang seragam, pengurangan stok berdasarkan resep menu menjadi akurat dan tidak membingungkan.

---

## 8. Lembar Self-Check

Klaim penerimaan berdasarkan 14 butir pada **Lampiran A**.

| No | Butir Penerimaan (Lampiran A) | Klaim | Keterangan |
|----|-------------------------------|:-----:|------------|
| 1 | Butir 1 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 2 | Butir 2 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 3 | Butir 3 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 4 | Butir 4 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 5 | Butir 5 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 6 | Butir 6 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 7 | Butir 7 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 8 | Butir 8 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 9 | Butir 9 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 10 | Butir 10 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 11 | Butir 11 | **Ya** | Sudah dikerjakan dan dapat dijalankan. |
| 12 | Aplikasi Mobile (APK) | **Tidak** | Tidak dikerjakan; fokus dialihkan penuh ke sistem Web. |
| 13 | Butir 13 | **Tidak** | Tidak dikerjakan. |
| 14 | Butir 14 | **Tidak** | Tidak dikerjakan. |

### Fitur Opsional yang Dikerjakan

| Kode | Fitur | Keterangan |
|------|-------|------------|
| **O3** | Penyesuaian stok lanjutan | Manajer dapat menyesuaikan stok bahan (misalnya karena rusak, hilang, atau hasil stok opname) dengan pencatatan alasan penyesuaian. |
| **O4** | Laporan jam ramai | Laporan yang menampilkan jam-jam dengan jumlah transaksi tertinggi untuk membantu pengaturan jadwal dan persiapan stok. |

---

## 9. Belum Selesai / Keterbatasan

- **Aplikasi mobile (APK) tidak diselesaikan** karena keterbatasan waktu dan penguasaan materi pengembangan aplikasi mobile.
- Ruang lingkup pekerjaan difokuskan pada **sistem Web** agar fitur wajib dapat selesai dengan baik.
- Fitur opsional yang dikerjakan hanya **O3 (Penyesuaian stok lanjutan)** dan **O4 (Laporan jam ramai)**.

---

## 10. Referensi dan Bantuan
- **Bantuan AI / Tools**: 
  - Pemanfaatan AI (Claude) digunakan secara terbuka dan kolaboratif untuk membantu perancangan diagram **PlantUML** (Class Diagram & ERD), penyusunan draf dokumentasi **README**, serta membantu konsultasi penulisan beberapa logika kode pemrograman pada sistem.
  - Seluruh hasil bantuan AI telah dipelajari, diuji, diintegrasikan, dan diverifikasi secara mandiri oleh penulis agar sesuai dengan kebutuhan dan ketentuan soal UKK.
- **Referensi Teknis**: 
  - Dokumentasi resmi [Laravel](https://laravel.com/docs), [PHP](https://www.php.net/docs.php), [MySQL](https://dev.mysql.com/doc/), dan [Tailwind CSS](https://tailwindcss.com/docs).