<?php

// Pratinjau tampilan dengan data contoh. Hanya dimuat di lingkungan local dan testing.

use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Route;

Route::prefix('pratinjau')->group(function () {
    $user = fn () => auth()->setUser(new GenericUser([
        'id' => 0,
        'name' => 'Contoh Pengguna',
        'unit' => 'Unit Contoh',
        'role' => new class
        {
            public function label(): string
            {
                return 'Mahasiswa';
            }
        },
    ]));

    Route::get('dashboard', function () use ($user) {
        $user();

        return view('dashboard', [
            'stats' => ['Baru' => 1, 'Diproses' => 2, 'Menunggu balasan' => 1, 'Selesai' => 8],
            'recentTickets' => [
                ['number' => 'CONTOH-004', 'subject' => 'Tidak bisa masuk ke portal akademik', 'status' => 'baru', 'updated_at' => now()->subMinutes(12), 'url' => '#'],
                ['number' => 'CONTOH-003', 'subject' => 'Proyektor ruang kelas tidak menyala', 'status' => 'diproses', 'updated_at' => now()->subHours(3), 'url' => '#'],
                ['number' => 'CONTOH-002', 'subject' => 'Permintaan akses Wi-Fi untuk perangkat baru di ruang dosen', 'status' => 'menunggu', 'updated_at' => now()->subDay(), 'url' => '#'],
                ['number' => 'CONTOH-001', 'subject' => 'Kartu mahasiswa tidak terbaca di perpustakaan', 'status' => 'selesai', 'updated_at' => now()->subDays(4), 'url' => '#'],
            ],
        ]);
    })->name('pratinjau.dashboard');

    Route::get('komponen', function () use ($user) {
        $user();

        return view('pratinjau.komponen');
    });
});
