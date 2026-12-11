# DIMARI

DIMARI adalah aplikasi pembelajaran digital marketing berbasis Laravel. Pengguna dapat mempelajari modul, menyelesaikan kuis mingguan, berdiskusi di forum, dan melihat progres. Mentor mengelola materi serta soal, sementara admin mengelola pengguna dan seluruh konten.

## Kebutuhan

- PHP 8.1 atau lebih baru dengan ekstensi yang dibutuhkan Laravel
- Composer
- Node.js dan npm
- MySQL

## Menjalankan secara lokal

1. Pasang dependensi PHP dan JavaScript:

   ```bash
   composer install
   npm install
   ```

2. Siapkan konfigurasi aplikasi:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Buat database MySQL, lalu sesuaikan `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.

4. Jalankan migrasi dan data awal:

   ```bash
   php artisan migrate --seed
   ```

5. Jalankan server aplikasi dan Vite di terminal terpisah:

   ```bash
   php artisan serve
   npm run dev
   ```

   Buka alamat yang ditampilkan oleh `php artisan serve`.

Untuk membuat aset produksi, jalankan `npm run build`.

## Akun data awal

Seeder membuat akun admin, mentor, dan pengguna. Semua akun seed menggunakan kata sandi `password`; ganti kata sandi tersebut sebelum aplikasi digunakan di lingkungan bersama atau produksi.

- Admin: `admin@dimari.id`
- Mentor: `mentor@dimari.id`
- Pengguna: `user1@dimari.id`

## Fitur utama

- Materi pembelajaran dengan penanda penyelesaian mingguan
- Kuis per modul dengan hasil dan ulasan jawaban
- Forum diskusi dan balasan
- Profil, avatar, pencatatan aktivitas, dan leaderboard
- Panel admin dan mentor untuk mengelola pengguna, modul, dan kuis

## Struktur kode

- `app/Http/Controllers`: alur aplikasi dan endpoint
- `app/Models`: model Eloquent
- `database/migrations`: skema database
- `database/seeders`: data awal untuk pengembangan
- `resources/views`: halaman Blade
- `resources/js` dan `resources/css`: aset frontend
- `routes`: rute web dan API
