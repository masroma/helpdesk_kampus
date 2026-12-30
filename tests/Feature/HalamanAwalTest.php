<?php

namespace Tests\Feature;

use Tests\TestCase;

class HalamanAwalTest extends TestCase
{
    public function test_halaman_awal_mengarah_ke_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }
}
