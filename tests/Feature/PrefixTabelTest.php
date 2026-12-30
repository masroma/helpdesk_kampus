<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PrefixTabelTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_tabel_memakai_prefix_helpdesk(): void
    {
        $tabel = array_column(Schema::getTables(), 'name');

        $this->assertContains('helpdesk_users', $tabel);

        foreach ($tabel as $nama) {
            $this->assertStringStartsWith('helpdesk_', $nama);
        }
    }

    public function test_semua_koneksi_database_memakai_prefix_helpdesk(): void
    {
        foreach (config('database.connections') as $nama => $koneksi) {
            $this->assertSame('helpdesk_', $koneksi['prefix'], "Koneksi {$nama}");
        }
    }
}
