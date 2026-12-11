<div align="center">

# DIMARI

### Ruang belajar digital marketing

Belajar lewat modul, ukur pemahaman dengan kuis mingguan, dan diskusikan materi bersama komunitas.

![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4?logo=php&logoColor=white)
![Laravel 10](https://img.shields.io/badge/Laravel-10-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-database-4479A1?logo=mysql&logoColor=white)

[Fitur](#fitur) · [Mulai](#mulai) · [Akun demo](#akun-demo) · [Struktur proyek](#struktur-proyek)

</div>

---

## Fitur

| Area | Yang tersedia |
| --- | --- |
| Pembelajaran | Materi per modul dengan status penyelesaian mingguan |
| Kuis | Kuis per modul, hasil, dan ulasan jawaban |
| Diskusi | Forum topik dan balasan antar pengguna |
| Progres | Profil, avatar, pencatatan aktivitas, dan leaderboard |
| Pengelolaan | Panel admin untuk pengguna dan konten; panel mentor untuk materi dan soal |

## Mulai

### Persyaratan

- PHP 8.1 atau lebih baru
- [Composer](https://getcomposer.org/)
- [Node.js dan npm](https://nodejs.org/)
- MySQL

### Instalasi lokal

1. Pasang dependensi:

   ```bash
   composer install
   npm install
   ```

2. Buat file konfigurasi dan kunci aplikasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat database MySQL, lalu isi `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` pada `.env`.

4. Buat tabel dan isi data awal:

   ```bash
   php artisan migrate --seed
   ```

5. Buat symbolic link agar avatar yang diunggah bisa ditampilkan:

   ```bash
   php artisan storage:link
   ```

6. Jalankan aplikasi. Buka dua terminal dari folder proyek:

   ```bash
   php artisan serve
   ```

   ```bash
   npm run dev
   ```

   Buka alamat lokal yang ditampilkan oleh `php artisan serve`. Untuk membuat aset produksi, jalankan `npm run build`.

## Akun demo

Seeder menyediakan akun berikut. Kata sandi untuk semua akun adalah `password`.

| Peran | Email |
| --- | --- |
| Admin | `admin@dimari.id` |
| Mentor | `mentor@dimari.id` |
| Pengguna | `user1@dimari.id` |

Ganti kata sandi akun seed sebelum memakai aplikasi di lingkungan bersama atau produksi.

## Struktur proyek

| Folder | Isi |
| --- | --- |
| `app/Http/Controllers` | Penanganan request dan alur aplikasi |
| `app/Models` | Model Eloquent |
| `database/migrations` | Skema database |
| `database/seeders` | Data awal untuk pengembangan |
| `resources/views` | Halaman Blade |
| `resources/js` dan `resources/css` | Aset frontend |
| `routes` | Rute web dan API |
