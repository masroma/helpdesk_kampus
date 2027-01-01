<?php

namespace Tests\Feature;

use Tests\TestCase;

class TampilanTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_halaman_login_memuat_field_yang_dipakai_logika_login(): void
    {
        $this->get('/login')->assertOk()
            ->assertSee('name="login"', false)
            ->assertSee('name="password"', false)
            ->assertSee('name="remember"', false);
    }

    public function test_pesan_gagal_masuk_terhubung_ke_field(): void
    {
        $this->withViewErrors(['login' => 'Email atau kata sandi salah.'])->view('auth.login')
            ->assertSee('Email atau kata sandi salah.')
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('aria-describedby="login-error"', false);
    }

    public function test_dashboard_kosong_dan_berisi_bisa_tampil(): void
    {
        // Tampilan dashboard dites lewat view supaya tidak bergantung pada aturan akses login.
        $this->view('dashboard')->assertSee('Belum ada tiket');
        $this->get('/pratinjau/dashboard')->assertOk()->assertSee('CONTOH-004')->assertDontSee('Belum ada tiket');
    }

    public function test_semua_komponen_bisa_tampil(): void
    {
        $this->get('/pratinjau/komponen')->assertOk()->assertSee('Menunggu balasan');
    }
}
