# Profil dan Layanan Digital Desa Paguyangan

Portal Desa Paguyangan, Kecamatan Paguyangan, Kabupaten Brebes, untuk mengenalkan profil desa dan wisata di sekitar Paguyangan–Bumiayu, menampilkan statistik kependudukan, serta mencatat dan memantau laporan infrastruktur. Website ini dibuat sebagai proyek mata kuliah **Komputer Masyarakat** oleh mahasiswa S-1 Teknik Informatika, FMIPA, Universitas Negeri Semarang.

## Rancangan dan alur kerja

| Pengguna | Alur |
| --- | --- |
| Pengunjung | Buka **Profil** untuk mengenal desa, atau buka **Wisata** untuk mencari dan memfilter destinasi. Halaman detail menampilkan galeri, rute, informasi kunjungan, serta tautan peta dan sumber. |
| Warga | Buka **Kependudukan** untuk melihat angka agregat, grafik perbandingan 12 desa, dan panduan administrasi. Untuk melaporkan masalah, isi formulir **Lapor Infrastruktur**. Simpan nomor laporan dan pantau progres di halaman laporan publik. |
| Petugas | Masuk lewat **Masuk Petugas**. Di **Kelola Penduduk**, lihat statistik BPS dan kelola rekap individu dengan fitur pencarian, filter RT/RW, tambah, edit, arsip, dan pulihkan. Di **Kelola Laporan**, periksa laporan dan lampiran serta isi catatan tindak lanjut. |

Permintaan masuk melalui `public/index.php`. Modul PHP memvalidasi masukan dan hak akses, menjalankan query ke MySQL lewat PDO, lalu merender template HTML yang sesuai. CSS dan JavaScript menangani tampilan serta interaksi di browser.

Progres laporan berjalan dari **Menunggu Verifikasi** → **Sedang Diproses** → **Selesai**. Foto laporan bersifat opsional dan menerima JPEG, PNG, atau WebP hingga 2 MB. Halaman publik menampilkan informasi tindak lanjut yang ditujukan untuk umum. Data identitas penduduk, kontak pelapor, dan lampiran tersedia di area petugas.

## Komponen dan teknologi

| Komponen | Penggunaan |
| --- | --- |
| **PHP 8.1+ dan PDO** | Perutean, template, sesi petugas, validasi formulir, dan akses database dengan *prepared statements*. |
| **MySQL atau MariaDB** | Penyimpanan profil, wisata, statistik BPS, akun petugas, rekap penduduk, dan laporan. |
| **HTML dan CSS** | Antarmuka responsif dengan CSS Grid, Flexbox, *media queries*, dan CSS khusus proyek. |
| **JavaScript vanilla** | Menu mobile, galeri, pratinjau lampiran, efek header saat digulir, dan grafik donat yang dihitung dari data halaman. |
| **Motion 15.0.1 dan Lenis 1.3.30** | Motion menjalankan animasi masuk kartu. Lenis menghaluskan gulir roda mouse dan trackpad. Kedua pustaka disediakan sebagai aset lokal. |
| **XAMPP** | Lingkungan uji di Windows untuk menyediakan PHP dan MySQL atau MariaDB. |

## Bahasa yang digunakan

- **PHP** untuk backend dan template server.
- **HTML** untuk struktur dan semantik halaman.
- **CSS** untuk gaya, tata letak responsif, dan transisi.
- **JavaScript** untuk interaksi antarmuka.
- **SQL** untuk skema, pengisian data awal, dan query.

## Data dan referensi

| Data | Sumber dan penggunaan |
| --- | --- |
| Profil dan kontak kecamatan | [Profil Kecamatan Paguyangan](https://paguyangan.brebeskab.go.id/profil-kecamatan/) dan [kanal kontak kecamatan](https://paguyangan.brebeskab.go.id/kontak-kami/). Informasi awal portal tersimpan di [`database/content.php`](database/content.php). |
| Destinasi wisata | [Visit Jawa Tengah](https://visitjawatengah.jatengprov.go.id/id/artikel/menikmati-keindahan-alam-brebes-teh-kaligua), [profil Kecamatan Paguyangan](https://paguyangan.brebeskab.go.id/profil-kecamatan/), dan [artikel wisata dari Kecamatan Bumiayu](https://bumiayu.brebeskab.go.id/14-2/). Rujukan masing-masing destinasi tercantum pada halaman detail dan di [`database/content.php`](database/content.php). |
| Statistik kependudukan | BPS Kabupaten Brebes, [*Kecamatan Paguyangan Dalam Angka 2026*](https://brebeskab.bps.go.id/id/publication/2026/09/28/2c56a4bf439bbd088d3c449e/kecamatan-paguyangan-dalam-angka-2026.html), tahun data **2025**. Tabel 3.1 (hlm. 27–28) menjadi sumber angka penduduk dan grafik per desa. Tabel 2.1.1 (hlm. 17) menjadi sumber jumlah RT/RW. |
| Data simulasi | [`database/demo.php`](database/demo.php) memuat 10 penduduk fiktif, empat KK contoh, tiga laporan fiktif, dan satu akun petugas demo untuk pengujian lokal. |

Statistik resmi dimuat dari [`database/population-bps.sql`](database/population-bps.sql). Tabel `official_population` menyimpan statistik Desa Paguyangan, dan `official_village_population` menyimpan jumlah penduduk desa pembanding untuk tahun yang sama. Grafik membaca angka dari database setiap kali halaman dimuat. Rekap individu dikelola petugas di tabel `residents`.

Foto dan ilustrasi wisata berada di [`public/assets/images/`](public/assets/images/). Galeri membaca foto dari folder tiap destinasi, mengurutkannya berdasarkan nama berkas, lalu memakai foto pertama sebagai sampul. Koleksi saat ini mencakup 11 foto Kebun Teh Kaligua, enam foto Waduk Penjalin, tiga foto Telaga Ranjeng, serta masing-masing satu ilustrasi Pabrik Teh Kaligua dan Teh Hitam Kaligua.

## Struktur kode

| Path | Peran |
| --- | --- |
| [`public/index.php`](public/index.php) | Titik masuk aplikasi dan perutean halaman. Folder `public/` menjadi *document root*. |
| [`public/assets/`](public/assets/) | Stylesheet, JavaScript, gambar destinasi, serta pustaka Motion dan Lenis. |
| [`app/modules/`](app/modules/) | Logika profil dan wisata, kependudukan, laporan, dan autentikasi. |
| [`app/views/`](app/views/) | Template halaman publik dan petugas. Folder `partials/` berisi komponen bersama, termasuk statistik dan grafik. |
| [`app/database.php`](app/database.php) dan [`app/http.php`](app/http.php) | Koneksi dan query PDO, serta fungsi bantu HTTP dan formulir. |
| [`database/`](database/) | Skema SQL, konten awal, data BPS, dan data simulasi. |
| [`config/`](config/) | Contoh konfigurasi database lokal. |
| [`scripts/`](scripts/) | Perintah untuk menyiapkan database dan membuat akun petugas. |

## Pembagian kerja

| Bagian | Anggota |
| --- | --- |
| **Frontend** | Shofwan, Ricky, Adel |
| **Backend** | Fiko, Daffa |

## Menjalankan di Windows dengan XAMPP

Aplikasi memerlukan PHP 8.1+ dengan ekstensi PDO MySQL, mbstring, dan fileinfo, serta MySQL atau MariaDB.

1. Aktifkan MySQL dari panel XAMPP. Buat basis data khusus simulasi lewat phpMyAdmin atau klien MySQL.

   ```sql
   CREATE DATABASE desa_paguyangan_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Buka PowerShell di folder proyek. Salin file contoh, lalu atur nama database, host, port, pengguna, dan kata sandi MySQL di `config/local.php`. Gunakan `dbname=desa_paguyangan_demo` dan `'demo' => true` untuk simulasi.

   ```powershell
   Copy-Item config/local.example.php config/local.php
   ```

3. Siapkan database dan jalankan server PHP. Contoh berikut memakai XAMPP di drive D. Sesuaikan lokasinya dengan instalasi masing-masing.

   ```powershell
   & 'D:\xampp\php\php.exe' scripts/setup.php --demo
   & 'D:\xampp\php\php.exe' -S 127.0.0.1:8091 -t public
   ```

4. Buka [portal lokal](http://127.0.0.1:8091/). Untuk mencoba Area Petugas dalam mode simulasi, gunakan nama pengguna `petugas-demo` dan kata sandi `PaguyanganDemo!2026`.

### Memperbarui instalasi yang sudah ada

Jalankan `git pull origin main`, lalu jalankan setup untuk memuat tabel dan data BPS yang diperlukan grafik. Setup dapat dijalankan ulang sambil mempertahankan catatan yang sudah ada.

```powershell
& 'D:\xampp\php\php.exe' scripts/setup.php
```

### Konfigurasi di luar simulasi

Gunakan database terpisah dengan mode demo nonaktif. Jalankan `php scripts/setup.php`, lalu `php scripts/create-officer.php nama-pengguna` untuk membuat akun petugas. Arahkan *document root* ke `public/` dan gunakan HTTPS. Konfigurasi dapat disimpan di `config/local.php` atau lewat variabel `DESA_DB_DSN`, `DESA_DB_USER`, `DESA_DB_PASSWORD`, dan `DESA_DEMO`.
