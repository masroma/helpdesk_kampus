<?php

namespace Tests\Feature\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AlurTiketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    #[TestWith(['mahasiswa'])]
    #[TestWith(['pegawai'])]
    public function test_alur_dari_buat_sampai_ditutup(string $role): void
    {
        $pelapor = User::factory()->{$role}()->create();
        $petugas = User::factory()->petugas()->create();
        $kategori = TicketCategory::factory()->create();

        $this->actingAs($pelapor)->get(route('tickets.create'))->assertOk()->assertSee($kategori->name);
        $this->post(route('tickets.store'), [
            'subject' => 'Wi-Fi perpustakaan mati',
            'category_id' => $kategori->id,
            'priority' => 'tinggi',
            'description' => 'Tidak bisa tersambung sejak pagi.',
        ])->assertRedirect();

        $ticket = Ticket::query()->sole();
        $this->assertSame($pelapor->id, $ticket->user_id);
        $this->assertSame(TicketStatus::Baru, $ticket->status);
        $this->get(route('tickets.index'))->assertOk()->assertSee($ticket->number)->assertSee('Wi-Fi perpustakaan mati');

        $this->actingAs($petugas)->get(route('tickets.index'))->assertSee('Wi-Fi perpustakaan mati');
        $this->post(route('tickets.claim', $ticket))->assertRedirect();
        $this->assertSame(TicketStatus::Diproses, $ticket->refresh()->status);
        $this->assertSame($petugas->id, $ticket->assigned_to);

        $this->post(route('tickets.reply', $ticket), ['body' => 'Di lantai berapa?', 'wait_for_reporter' => '1'])->assertRedirect();
        $this->assertSame(TicketStatus::Menunggu, $ticket->refresh()->status);

        $this->actingAs($pelapor)->post(route('tickets.reply', $ticket), ['body' => 'Lantai dua.'])->assertRedirect();
        $this->assertSame(TicketStatus::Diproses, $ticket->refresh()->status);
        $this->assertSame(2, $ticket->replies_count);

        $this->actingAs($petugas)->post(route('tickets.resolve', $ticket))->assertRedirect();
        $this->assertSame(TicketStatus::Selesai, $ticket->refresh()->status);
        $this->assertNotNull($ticket->resolved_at);

        $this->actingAs($pelapor)->get(route('tickets.show', $ticket))->assertOk()
            ->assertSeeInOrder(['Tidak bisa tersambung', 'Di lantai berapa?', 'Lantai dua.'])
            ->assertSee('Sudah beres, tutup tiket');
        $this->post(route('tickets.close', $ticket))->assertRedirect();
        $this->assertSame(TicketStatus::Ditutup, $ticket->refresh()->status);

        $this->post(route('tickets.reply', $ticket), ['body' => 'Halo?'])->assertForbidden();
    }

    public function test_balasan_pelapor_membuka_kembali_tiket_selesai(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->handledBy($petugas)->status(TicketStatus::Selesai)->create(['resolved_at' => now()]);

        $this->actingAs($ticket->reporter)->post(route('tickets.reply', $ticket), ['body' => 'Masih mati.']);

        $this->assertSame(TicketStatus::Diproses, $ticket->refresh()->status);
        $this->assertNull($ticket->resolved_at);
    }

    public function test_balasan_petugas_otomatis_mengambil_tiket(): void
    {
        $petugas = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($petugas)->post(route('tickets.reply', $ticket), ['body' => 'Kami cek dulu.']);

        $this->assertSame($petugas->id, $ticket->refresh()->assigned_to);
        $this->assertSame(TicketStatus::Diproses, $ticket->status);
    }

    public function test_tiket_yang_sudah_diambil_tidak_bisa_direbut(): void
    {
        $pertama = User::factory()->petugas()->create();
        $ticket = Ticket::factory()->handledBy($pertama)->create();

        $this->actingAs(User::factory()->petugas()->create())
            ->post(route('tickets.claim', $ticket))->assertSessionHasErrors('ticket');

        $this->assertSame($pertama->id, $ticket->refresh()->assigned_to);
    }

    public function test_tiket_aktif_tidak_bisa_ditutup_pelapor(): void
    {
        $ticket = Ticket::factory()->create();

        $this->actingAs($ticket->reporter)->post(route('tickets.close', $ticket))->assertSessionHasErrors('ticket');
        $this->assertSame(TicketStatus::Baru, $ticket->refresh()->status);
    }

    public function test_petugas_mengubah_rincian_dan_membuka_kembali(): void
    {
        $petugas = User::factory()->petugas()->create();
        $kategori = TicketCategory::factory()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($petugas)->patch(route('tickets.update', $ticket), [
            'category_id' => $kategori->id, 'priority' => 'mendesak', 'assigned_to' => $petugas->id,
        ])->assertSessionHasNoErrors();

        $ticket->refresh();
        $this->assertSame($kategori->id, $ticket->category_id);
        $this->assertSame('mendesak', $ticket->priority->value);
        $this->assertSame(TicketStatus::Diproses, $ticket->status);

        // Melepas tiket mengembalikannya ke antrean.
        $this->patch(route('tickets.update', $ticket), [
            'category_id' => $kategori->id, 'priority' => 'mendesak', 'assigned_to' => '',
        ])->assertSessionHasNoErrors();
        $this->assertNull($ticket->refresh()->assigned_to);
        $this->assertSame(TicketStatus::Baru, $ticket->status);

        // Tiket hanya bisa diberikan kepada petugas.
        $this->patch(route('tickets.update', $ticket), [
            'category_id' => $kategori->id, 'priority' => 'mendesak', 'assigned_to' => $ticket->user_id,
        ])->assertSessionHasErrors('assigned_to');

        $this->post(route('tickets.resolve', $ticket));
        $this->post(route('tickets.reopen', $ticket));
        $this->assertSame(TicketStatus::Diproses, $ticket->refresh()->status);
    }

    public function test_isian_wajib_dan_kategori_nonaktif_ditolak(): void
    {
        $kategori = TicketCategory::factory()->create(['is_active' => false]);

        $this->actingAs(User::factory()->mahasiswa()->create())
            ->post(route('tickets.store'), ['subject' => '', 'category_id' => $kategori->id, 'priority' => 'x', 'description' => ''])
            ->assertSessionHasErrors(['subject', 'category_id', 'priority', 'description']);

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_isi_tiket_di_escape(): void
    {
        $ticket = Ticket::factory()->create(['description' => '<script>alert(1)</script>']);

        $this->actingAs($ticket->reporter)->get(route('tickets.show', $ticket))
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
