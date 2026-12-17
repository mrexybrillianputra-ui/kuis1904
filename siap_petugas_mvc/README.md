# SIAP PETUGAS — Sistem Asesmen Petugas

Starter aplikasi asesmen petugas berbasis **Laravel MVC** dan MySQL. Repository ini memisahkan route, controller, model, middleware, migration, dan tampilan Blade untuk mendukung pengembangan aplikasi secara terstruktur.

## Rancangan role

- **Admin**: autentikasi akun dan pengelolaan kegiatan serta kode akses kegiatan.
- **Control Center**: autentikasi/session pengelola untuk mengatur kuis, soal, petugas, dan rekap.
- **Publik**: memilih kegiatan, petugas, jenis kuis, memasukkan kode akses kegiatan, lalu mengikuti asesmen.

## Teknologi

- PHP 8.2+ (sesuaikan dengan versi Laravel yang dipakai)
- Laravel
- MySQL / MariaDB
- Blade, HTML, CSS

## Instalasi lokal (Laragon)

1. Buat proyek Laravel baru:

   ```bash
   composer create-project laravel/laravel siap-petugas
   ```

2. Salin isi folder starter repository ini ke root proyek Laravel yang baru. Jika diminta, gabungkan folder `app`, `routes`, `database`, dan `resources`.
3. Salin `.env.example` menjadi `.env`, lalu sesuaikan konfigurasi database.
4. Buat database MySQL bernama `siap_petugas` (atau nama sesuai `.env`).
5. Jalankan perintah:

   ```bash
   php artisan key:generate
   php artisan migrate
   php artisan serve
   ```

6. Buka `http://127.0.0.1:8000`.

## Publikasi ke GitHub

1. Buat repository baru di GitHub, misalnya `siap-petugas`.
2. Jangan mengunggah file `.env`, password, token, data peserta, atau database produksi.
3. Dari folder project, jalankan:

   ```bash
   git init
   git add .
   git commit -m "Initial SIAP PETUGAS Laravel MVC starter"
   git branch -M main
   git remote add origin https://github.com/USERNAME/siap-petugas.git
   git push -u origin main
   ```

   Ganti `USERNAME` dengan username GitHub milik Anda.

## Catatan status

Ini adalah **starter/template MVC untuk pengembangan**, bukan aplikasi produksi lengkap. Sebelum digunakan, pastikan controller, login/session, middleware role, validasi, kebijakan kode akses, pengerjaan kuis, penyimpanan jawaban, pembahasan, rekap, dan keamanan sudah dilengkapi serta diuji. Jangan menggunakan kredensial demo atau data pribadi sungguhan.
