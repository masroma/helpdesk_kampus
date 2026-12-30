# Helpdesk Kampus

Aplikasi helpdesk internal Universitas Paramadina untuk pegawai dan mahasiswa. Dibuat dengan Laravel 13, Blade, dan Tailwind CSS 4.

## Kebutuhan

- PHP 8.3 atau lebih baru, dengan ekstensi `pdo_sqlite` (atau `pdo_mysql` untuk MySQL)
- Composer 2
- Node.js 22.12 atau lebih baru, beserta npm

## Menjalankan di komputer sendiri

```bash
git clone https://github.com/masroma/helpdesk_kampus.git
cd helpdesk_kampus
composer setup
php artisan serve
```

Buka http://localhost:8000.

`composer setup` memasang paket, membuat `.env` dari `.env.example`, membuat `APP_KEY`, menjalankan migrasi, dan membangun CSS serta JavaScript. Database bawaannya SQLite, jadi tidak perlu memasang server database.

Saat mengubah tampilan, jalankan `npm run dev` di terminal kedua supaya perubahan langsung terlihat.

## Mengubah tampilan

- **Logo:** simpan file resmi sebagai `public/images/logo-paramadina.svg` atau `.png`. Kotak "Logo sementara" langsung berganti.
- **Warna:** ubah nilai `--color-brand-*` di `resources/css/app.css`. Warna sekarang masih tebakan.
- **Komponen:** lihat contohnya di `/pratinjau/komponen` dan `/pratinjau/dashboard`. Keduanya memakai data contoh dan hanya ada saat `APP_ENV=local`.

## Login dan peran

Ada tiga peran: `pegawai`, `mahasiswa`, dan `petugas` (petugas helpdesk). Pengguna masuk dengan email, NIM, atau NIP beserta kata sandi.

Isi akun contoh di komputer sendiri dengan `php artisan db:seed`. Kata sandi semuanya `password`:

| Peran | Email | NIM/NIP |
| --- | --- | --- |
| Petugas | petugas@example.com | P0001 |
| Pegawai | pegawai@example.com | P0002 |
| Mahasiswa | mahasiswa@example.com | M0001 |

Akun contoh tidak dibuat di luar lingkungan `local` dan `testing`.

Batasi rute per peran dengan middleware `role`:

```php
Route::middleware(['auth', 'role:petugas'])->group(...);
Route::middleware(['auth', 'role:pegawai,mahasiswa'])->group(...);
```

## Alur tiket

`baru` → `diproses` ⇄ `menunggu` (balasan pelapor) → `selesai` → `ditutup`

- Pegawai dan mahasiswa membuat tiket dan hanya melihat tiketnya sendiri. Petugas melihat semua tiket.
- Petugas mengambil tiket, membalas, lalu menandainya selesai. Balasan pertama petugas otomatis mengambil tiket.
- Balasan pelapor pada tiket selesai membukanya kembali. Pelapor menutup tiket kalau masalahnya sudah beres.
- Semua perubahan status ada di `app/Services/TicketWorkflow.php`, dan hak aksesnya di `app/Policies/TicketPolicy.php`.

Isi kategori awal di server dengan `php artisan db:seed --class=TicketCategorySeeder`. Perintah ini aman dijalankan ulang.

## Memakai MySQL atau MariaDB

Buat database kosong, lalu ubah bagian ini di `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=helpdesk_kampus
DB_USERNAME=isi_username
DB_PASSWORD=isi_password
```

Setelah itu jalankan `php artisan migrate`.

## Prefix tabel

Semua tabel berawalan `helpdesk_`, misalnya `helpdesk_users`. Awalan ditambahkan otomatis dari `DB_PREFIX`, jadi di migrasi dan model cukup tulis nama tanpa awalan:

```php
Schema::create('tickets', ...); // menjadi helpdesk_tickets
```

Pada SQL mentah, tulis nama lengkapnya. Jangan mengubah `DB_PREFIX` setelah migrasi dijalankan.

## Tes

```bash
php artisan test          # tes aplikasi
vendor/bin/pint --test    # kerapian kode PHP
```

## Memasang di server

Di `.env` server, isi `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL` dengan alamat aplikasi. Lalu jalankan:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan optimize
```

Jalankan `php artisan key:generate` sekali saja, saat pemasangan pertama. Aktifkan OPcache di PHP supaya aplikasi lebih cepat, dan arahkan web server ke folder `public`.

File `.env` berisi rahasia dan tidak boleh masuk ke Git.
