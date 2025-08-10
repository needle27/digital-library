# Digital-Library
Tugas WEB 2
=======
Nama: Samsudin
NIM: 211011450312
Web 2 (Tugas Semester Pendek)

=======
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

Sistem Perpustakaan Digital
Ini adalah Sistem Perpustakaan Digital yang dibangun menggunakan Laravel dan Filament. Sistem ini dirancang untuk mengelola perpustakaan, memungkinkan pengguna untuk meminjam buku, melacak buku yang terlambat, dan mengelola pengguna dengan berbagai status.

Fitur
Manajemen Pengguna: Admin dapat mengelola pengguna (aktif, ditangguhkan).

Manajemen Buku: Admin dapat menambah, mengedit, dan mengelola buku, serta mengkategorikan buku.

Manajemen Peminjaman: Pengguna dapat meminjam buku, dan sistem melacak buku yang terlambat.

Panel Admin: Panel admin menggunakan Filament, yang menyediakan antarmuka elegan untuk mengelola sistem.

Seeder: Menghasilkan data dummy untuk pengujian, termasuk peminjaman yang terlambat, pengguna yang ditangguhkan, dan buku.

Persyaratan
Sebelum memulai, pastikan kamu memiliki PHP versi terbaru dan dependensi lainnya terinstal.

PHP >= 8.0
Composer
Laravel 12

Instalasi
Ikuti langkah-langkah berikut untuk menyiapkan proyek ini di mesin lokal kamu.

1. Clone Repository
Clone repository ini ke mesin lokal kamu:

bash
Copy
Edit
git clone https://github.com/needle27/digital-library.git
cd digital-library
2. Instal Dependensi
Instal dependensi yang diperlukan untuk proyek ini:

bash
Copy
Edit
composer install
npm install
3. Siapkan File Environment
Salin file .env.example dan buat file .env:

bash
Copy
Edit
cp .env.example .env
Kemudian, konfigurasi database dan pengaturan lainnya di file .env.

Nama Database: library_digital

Jenis Koneksi Database: Gunakan MySQL atau SQLite untuk pengembangan lokal.

4. Generate Application Key
Generate application key dengan menjalankan:

bash
Copy
Edit
php artisan key:generate
5. Jalankan Migrations
Jalankan migrations untuk menyiapkan skema database:

bash
Copy
Edit
php artisan migrate
6. Seed Database
Hasilkan data dummy (buku, pengguna, peminjaman) menggunakan seeder:

bash
Copy
Edit
php artisan db:seed
7. Kompilasi Aset (Jika Diperlukan)
Jika kamu perlu mengompilasi CSS dan JS untuk frontend, jalankan:

bash
Copy
Edit
npm run dev
8. Jalankan Aplikasi
Jalankan server pengembangan lokal:

bash
Copy
Edit
php artisan serve
Sekarang, buka aplikasi di browser pada http://127.0.0.1:8000.

Dashboard
Filament Dashboard mencakup beberapa widget interaktif:

Widget Peminjaman Terlambat: Menampilkan tabel peminjaman yang terlambat.

Widget Pengguna yang Ditangguhkan: Menampilkan daftar pengguna yang ditangguhkan.

Widget Statistik Buku: Menampilkan statistik tentang jumlah buku yang tersedia, buku yang dipinjam, dan kategori buku.

Manajemen Pengguna
Admin dapat mengelola pengguna langsung melalui Filament Admin Panel. Pengguna dapat dihapus, diaktifkan, atau ditangguhkan.

Peminjaman Buku
Pengguna dapat meminjam buku dari perpustakaan. Sistem ini melacak tanggal peminjaman dan tanggal pengembalian. Buku yang terlambat akan ditampilkan di dashboard.

Frontend
Frontend dibangun menggunakan Blade, yang merupakan mesin templating dari Laravel. Blade digunakan untuk merender tampilan dan menampilkan data secara dinamis kepada pengguna.

Panel Admin
Panel Admin menggunakan Filament, yang merupakan antarmuka admin berbasis Laravel yang elegan. Panel admin memungkinkan admin untuk mengelola:

Buku

Pengguna

Kategori

Peminjaman

Seeder
Seeder digunakan untuk mengisi database dengan data dummy untuk keperluan pengujian. Seeder yang digunakan:

BookSeeder: Mengisi tabel books dengan data buku contoh.

CategorySeeder: Mengisi tabel categories dengan kategori buku.

UserSeeder: Mengisi tabel users dengan data pengguna.

BorrowSeeder: Mengisi tabel borrows dengan data peminjaman contoh.

DatabaseSeeder: Menjalankan semua seeder yang ada.

Struktur Direktori
Berikut adalah struktur dasar proyek ini:

bash
Copy
Edit
/app
  /Filament
    /Widgets
      - OverdueBorrowsWidget.php
      - SuspendedUsersWidget.php
  /Models
    - User.php
    - Book.php
    - Borrow.php
  /Database
    /Seeders
      - BorrowSeeder.php
  /Filament/Pages
    - Dashboard.php
/resources
  /views
    /filament
      /widgets
        - overdue-borrows.blade.php
        - suspended-users.blade.php
  /css
    - app.css
Kontribusi
Silakan fork repository ini, buat cabang (branch), dan kirimkan pull request. Pastikan untuk mengikuti standar kode yang ada dan menulis pesan commit yang jelas.

Lisensi
Proyek ini dilisensikan di bawah MIT License - lihat file LICENSE untuk detailnya.
