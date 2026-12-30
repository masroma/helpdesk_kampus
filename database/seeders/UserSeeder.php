<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Akun contoh dengan kata sandi "password". Hanya untuk komputer lokal dan tes,
     * karena kata sandinya tertulis di repo publik.
     */
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            $this->command?->warn('Akun contoh dilewati karena bukan lingkungan lokal.');

            return;
        }

        $accounts = [
            ['petugas', 'Petugas Contoh', 'petugas@example.com', 'P0001', 'Helpdesk'],
            ['pegawai', 'Pegawai Contoh', 'pegawai@example.com', 'P0002', 'Biro Akademik'],
            ['mahasiswa', 'Mahasiswa Contoh', 'mahasiswa@example.com', 'M0001', 'Teknik Informatika'],
        ];

        foreach ($accounts as [$role, $name, $email, $nomorInduk, $unit]) {
            if (User::where('email', $email)->doesntExist()) {
                User::factory()->{$role}()->create([
                    'name' => $name,
                    'email' => $email,
                    'nomor_induk' => $nomorInduk,
                    'unit' => $unit,
                ]);
            }
        }
    }
}
