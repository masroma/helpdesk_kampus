<?php

namespace Database\Seeders;

use App\Models\TicketCategory;
use Illuminate\Database\Seeder;

/** Daftar awal kategori. Aman dijalankan ulang, juga di server produksi. */
class TicketCategorySeeder extends Seeder
{
    public const NAMES = [
        'Akun dan Email Kampus',
        'Jaringan dan Wi-Fi',
        'Sistem Akademik',
        'Komputer dan Perangkat',
        'Ruangan dan Fasilitas',
        'Administrasi dan Surat',
        'Lainnya',
    ];

    public function run(): void
    {
        foreach (self::NAMES as $i => $name) {
            TicketCategory::query()->firstOrCreate(['name' => $name], ['sort_order' => $i + 1]);
        }
    }
}
