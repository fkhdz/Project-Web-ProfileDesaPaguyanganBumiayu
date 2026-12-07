# Profil dan Layanan Digital Desa Paguyangan

Proyek Komputer Masyarakat, S-1 Teknik Informatika, FMIPA, Universitas Negeri Semarang. Portal ini meliputi profil desa, katalog wisata sekitar Paguyangan dan Bumiayu, statistik kependudukan, serta pelaporan infrastruktur.

Desa Paguyangan secara administratif berada di Kecamatan Paguyangan, Kabupaten Brebes. Lihat [profil resmi kecamatan](https://paguyangan.brebeskab.go.id/profil-kecamatan/). Jam dan kontak langsung balai desa belum terverifikasi. Portal menautkan [kanal informasi kecamatan](https://paguyangan.brebeskab.go.id/kontak-kami/).

## Menjalankan di Windows dengan XAMPP

1. Aktifkan MySQL dari panel XAMPP. Di phpMyAdmin atau klien MySQL, buat basis data **khusus simulasi**.

   ```sql
   CREATE DATABASE desa_paguyangan_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Buka PowerShell di folder proyek. Salin `config/local.example.php` menjadi `config/local.php`. Atur `dbname=desa_paguyangan_demo`, port, nama pengguna, dan kata sandi untuk MySQL lokal. Atur `'demo' => true` pada konfigurasi.

   ```powershell
   Copy-Item config/local.example.php config/local.php
   ```

3. Inisialisasi skema dan jalankan aplikasi. Contoh berikut memakai lokasi XAMPP di drive D. Sesuaikan path bila instalasinya berbeda.

   ```powershell
   & 'D:\xampp\php\php.exe' scripts/setup.php --demo
   & 'D:\xampp\php\php.exe' -S 127.0.0.1:8091 -t public
   ```

4. Buka [portal di localhost](http://127.0.0.1:8091/). Untuk mencoba area petugas, gunakan **petugas-demo** dengan kata sandi **PaguyanganDemo!2026**. Akun ini hanya untuk simulasi lokal.

Aplikasi membutuhkan PHP 8.1+ dengan PDO MySQL, mbstring, dan fileinfo serta MySQL atau MariaDB. Jika sesi atau unggahan di XAMPP gagal karena izin folder sementara, pakai direktori sementara yang bisa ditulis oleh akun yang menjalankan PHP. Untuk lingkungan tanpa file konfigurasi lokal, gunakan variabel `DESA_DB_DSN`, `DESA_DB_USER`, `DESA_DB_PASSWORD`, dan `DESA_DEMO`.

Jika memperbarui instalasi yang sudah ada, jalankan kembali `php scripts/setup.php` untuk mengimpor angka BPS. Setup dapat diulang dengan aman.

## Alur aplikasi

- **Profil dan wisata.** Profil dan katalog diambil dari tabel `village_profile` dan `destinations`. Katalog dapat difilter berdasarkan kategori dan nama. Detail destinasi menyediakan lokasi umum, tips, rujukan, peta, dan salin tautan. Foto pada portal adalah ilustrasi yang dibuat dengan ImageGen. Jadwal kunjungan perlu dikonfirmasi melalui pengelola.
- **Kependudukan.** Halaman publik menampilkan data agregat Desa Paguyangan dari [BPS Kabupaten Brebes](https://brebeskab.bps.go.id/id/publication/2026/09/28/2c56a4bf439bbd088d3c449e/kecamatan-paguyangan-dalam-angka-2026.html), tahun data 2025. Petugas mengelola catatan penduduk melalui area yang dilindungi login. NIK unik, termasuk di arsip. Satu nomor KK dapat dipakai oleh beberapa anggota keluarga.
- **Laporan infrastruktur.** Warga memperoleh nomor laporan setelah pengiriman. Mereka dapat memfilter status dan kategori pada papan publik. Petugas melihat lokasi spesifik, data kontak, dan lampiran, lalu memperbarui status dari Menunggu Verifikasi ke Sedang Diproses dan Selesai. Petugas dapat menulis judul dan catatan publik tanpa mencantumkan identitas. Foto JPEG, PNG, atau WebP berukuran maksimal 2 MB disimpan di database dan hanya disajikan kepada petugas.
- **Penyimpanan.** Perubahan bertahan di MySQL. Seed simulasi mencakup 10 penduduk fiktif, empat KK, tiga laporan fiktif, dan satu akun demo. Menjalankan skrip setup kembali tidak mengganti data yang sudah diubah. Untuk memulai simulasi baru, buat database demo baru dan jalankan setup dengan konfigurasi yang menunjuk ke database itu.

## Struktur kode

- `public/` merupakan document root, dengan satu entry point, CSS, JavaScript, dan aset.
- `app/modules/` memuat logika profil dan wisata, penduduk, laporan, serta autentikasi.
- `app/views/` memuat template halaman dan komponen bersama.
- `database/` memuat skema, konten, dan data simulasi.
- `scripts/` memuat perintah CLI untuk instalasi dan pembuatan akun petugas.

Untuk pemasangan di luar simulasi lokal, gunakan database terpisah dengan mode demo nonaktif. Jalankan `php scripts/setup.php` tanpa opsi `--demo`, kemudian `php scripts/create-officer.php nama-pengguna` untuk membuat akun dengan kata sandi acak. Arahkan document root server ke `public/`, gunakan HTTPS dan akun database aplikasi sendiri. Simpan kredensial di konfigurasi lokal atau variabel lingkungan.

Repositori proyek: [fkhdz/Project-Web-ProfileDesaPaguyanganBumiayu](https://github.com/fkhdz/Project-Web-ProfileDesaPaguyanganBumiayu).

## Ilustrasi

Dibuat dengan ImageGen bawaan untuk portal wisata mahasiswa, dengan komposisi lanskap editorial, warna alam, dan format pemotongan 16:10. Adegan tiap aset:

- `public/assets/images/kaligua.jpg` — Wide rows of tea bushes follow contours across a sloping Javanese highland, Mount Slamet silhouette, early light and soft mist. Hero photo composition.
- `public/assets/images/ranjeng.jpg` — Quiet small highland lake enclosed by dense green tropical forest at the foot of Mount Slamet, viewed from shore.
- `public/assets/images/penjalin.jpg` — A broad freshwater reservoir in the hills of central Java, with earthen shore and an understated historic water-control structure in the distance.
- `public/assets/images/pabrik.jpg` — A historic Central Javanese tea factory, low whitewashed buildings with terracotta roofs beside a hillside tea plantation, seen from outdoors.
- `public/assets/images/teh.jpg` — A glass cup of amber black tea beside a small spoon and tea leaves on a simple wooden table, at a modest Javanese farm stall, with green hills out of focus.
