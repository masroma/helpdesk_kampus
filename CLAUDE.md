# Helpdesk Paramadina

Aplikasi helpdesk internal kampus: Laravel, Blade, Tailwind CSS, Vite.

- Semua tabel berawalan `helpdesk_` lewat `DB_PREFIX` pada koneksi database. Di migrasi, model, dan aturan validasi, tulis nama tabel tanpa awalan: `Schema::create('tickets')` menjadi `helpdesk_tickets`. SQL mentah harus memakai nama lengkap.
- `Model::shouldBeStrict()` aktif di luar produksi, jadi muat relasi dengan `with()`.
- Teks antarmuka berbahasa Indonesia.
- Repo ini publik. Jangan commit `.env`, kata sandi, atau data pribadi.
- Sebelum push: `php artisan test`, `vendor/bin/pint --test`, `npm run build`.
