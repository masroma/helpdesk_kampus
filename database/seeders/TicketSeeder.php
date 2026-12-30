<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use App\Services\TicketWorkflow;
use Illuminate\Database\Seeder;

/** Tiket contoh untuk mencoba alur di komputer sendiri. */
class TicketSeeder extends Seeder
{
    public function run(TicketWorkflow $workflow): void
    {
        if (! app()->environment('local', 'testing') || Ticket::query()->exists()) {
            return;
        }

        $users = User::query()->whereIn('email', ['petugas@example.com', 'pegawai@example.com', 'mahasiswa@example.com'])->get()->keyBy('email');
        $petugas = $users['petugas@example.com'];
        $pegawai = $users['pegawai@example.com'];
        $mahasiswa = $users['mahasiswa@example.com'];
        $kategori = TicketCategory::query()->pluck('id', 'name');

        $buat = fn (User $user, string $nama, string $prioritas, string $judul, string $isi): Ticket => $workflow->open($user, [
            'category_id' => $kategori[$nama],
            'priority' => $prioritas,
            'subject' => $judul,
            'description' => $isi,
        ]);

        $kartu = $buat($mahasiswa, 'Akun dan Email Kampus', 'sedang', 'Lupa kata sandi email kampus', 'Saya tidak bisa masuk ke email kampus sejak kemarin.');
        $workflow->reply($kartu, $petugas, 'Kata sandi sudah kami atur ulang. Silakan dicoba lagi.');
        $workflow->resolve($kartu, $petugas);

        $proyektor = $buat($pegawai, 'Ruangan dan Fasilitas', 'tinggi', 'Proyektor ruang rapat tidak menyala', "Lampu indikatornya berkedip merah.\nRuangan dipakai rapat besok pagi.");
        $workflow->reply($proyektor, $petugas, 'Boleh kirim nomor ruangannya?', waitForReporter: true);

        $wifi = $buat($mahasiswa, 'Jaringan dan Wi-Fi', 'mendesak', 'Wi-Fi perpustakaan sering terputus', 'Koneksi putus setiap beberapa menit di area baca.');
        $workflow->claim($wifi, $petugas);

        $buat($pegawai, 'Komputer dan Perangkat', 'rendah', 'Permintaan pemasangan printer baru', 'Printer sudah datang dan perlu disambungkan ke jaringan.');
        $buat($mahasiswa, 'Sistem Akademik', 'sedang', 'Nilai mata kuliah belum muncul', 'Nilai semester ini belum tampil di portal.');
    }
}
