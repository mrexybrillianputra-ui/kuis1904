# SIAP PETUGAS — Laravel MVC starter

Paket ini adalah kerangka/patch untuk proyek Laravel baru atau yang sudah ada. Bukan full Laravel vendor/framework.

## Instalasi
1. Buat proyek: `composer create-project laravel/laravel siap-petugas`
2. Salin folder `app`, `routes`, `database`, dan `resources` dari paket ini ke proyek Laravel (gabungkan file).
3. Atur `.env` untuk MySQL, lalu `php artisan key:generate`.
4. Jalankan `php artisan migrate`.
5. Buat akun admin/control secara aman melalui seeder atau artisan command (jangan menyimpan password plain text).
6. Jalankan `php artisan serve`.

## Role
- Admin: login username/password; kelola kegiatan dan kode akses kegiatan.
- Control Center: login memakai kode Control Center yang disimpan server; session role `control`.
- Publik: tanpa akun, mengakses kegiatan dengan kode akses kegiatan, lalu mengerjakan kuis.

## Catatan keamanan
- Kode kegiatan hanya mengizinkan peserta untuk kegiatan tersebut, bukan login Admin.
- Password di-hash menggunakan Laravel Hash.
- Session disimpan server-side sesuai konfigurasi Laravel.
- Untuk produksi gunakan HTTPS, CSRF, rate limiting, validasi, dan audit log.
- Tambahkan CRUD soal/petugas/kuis dan tampilan Blade sesuai kebutuhan sebelum digunakan produksi.

## Daftarkan middleware role

Laravel 11/12: di `bootstrap/app.php`, tambahkan alias pada konfigurasi middleware:

```php
->withMiddleware(function (\Illuminate\Foundation\Configuration\Middleware $middleware) {
    $middleware->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
})
```

Laravel 10 atau lebih lama: daftarkan alias `role` di `$middlewareAliases` pada `app/Http/Kernel.php`.

## Konfigurasi akun admin

Buat hash password via Tinker, misalnya:
`php artisan tinker` lalu `Hash::make('PasswordKuatAnda')`

Simpan hash hasilnya di `.env`:
`SIAP_ADMIN_USERNAME=admin`
`SIAP_ADMIN_PASSWORD_HASH="hash-yang-dihasilkan"`
`SIAP_CONTROL_CODE=kode-control-center-kuat`

Jangan menggunakan password/kode demo yang tertanam di JavaScript.
