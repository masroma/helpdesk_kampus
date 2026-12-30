<?php

namespace Tests\Feature;

use Tests\TestCase;

class HalamanAwalTest extends TestCase
{
    public function test_halaman_awal_bisa_dibuka(): void
    {
        $this->withoutVite();

        $this->get('/')->assertOk()->assertSee('Helpdesk');
    }
}
