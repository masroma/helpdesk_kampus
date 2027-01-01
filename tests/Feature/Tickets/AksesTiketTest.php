<?php

namespace Tests\Feature\Tickets;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesTiketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('tickets.index'))->assertRedirect(route('login'));
    }

    public function test_pengguna_tidak_bisa_menyentuh_tiket_orang_lain(): void
    {
        $ticket = Ticket::factory()->create(['subject' => 'Rahasia orang lain']);
        $this->actingAs(User::factory()->mahasiswa()->create());

        $this->get(route('tickets.index'))->assertOk()->assertDontSee('Rahasia orang lain');
        $this->get(route('tickets.index', ['cari' => $ticket->number]))->assertDontSee('Rahasia orang lain');
        $this->get(route('tickets.show', $ticket))->assertNotFound();
        $this->post(route('tickets.reply', $ticket), ['body' => 'Hai'])->assertNotFound();
        $this->patch(route('tickets.update', $ticket))->assertNotFound();

        foreach (['claim', 'resolve', 'reopen', 'close'] as $aksi) {
            $this->post(route("tickets.$aksi", $ticket))->assertNotFound();
        }

        $this->assertDatabaseCount('ticket_replies', 0);
    }

    public function test_pelapor_tidak_bisa_memakai_aksi_petugas(): void
    {
        $ticket = Ticket::factory()->create();
        $this->actingAs($ticket->reporter);

        $this->patch(route('tickets.update', $ticket))->assertForbidden();

        foreach (['claim', 'resolve', 'reopen'] as $aksi) {
            $this->post(route("tickets.$aksi", $ticket))->assertForbidden();
        }
    }

    public function test_petugas_tidak_membuat_tiket(): void
    {
        $this->actingAs(User::factory()->petugas()->create());

        $this->get(route('tickets.create'))->assertForbidden();
    }
}
