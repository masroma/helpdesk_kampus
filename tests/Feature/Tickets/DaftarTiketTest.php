<?php

namespace Tests\Feature\Tickets;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DaftarTiketTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_jumlah_query_tetap_walau_tiket_bertambah(): void
    {
        $petugas = User::factory()->petugas()->create();
        $this->actingAs($petugas);

        Ticket::factory(2)->handledBy($petugas)->create();
        $sedikit = $this->hitungQuery();

        Ticket::factory(13)->handledBy($petugas)->create();
        $banyak = $this->hitungQuery();

        $this->assertSame($sedikit, $banyak);
        $this->assertLessThanOrEqual(6, $banyak);
    }

    public function test_daftar_dibagi_per_halaman_dan_menyimpan_saringan(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();
        $kategori = TicketCategory::factory()->create();
        Ticket::factory(16)->for($mahasiswa, 'reporter')->for($kategori, 'category')->create();

        $this->actingAs($mahasiswa)->get(route('tickets.index', ['status' => 'baru']))
            ->assertViewHas('tickets', fn ($tickets) => $tickets->count() === 15 && $tickets->total() === 16)
            ->assertSee('status=baru&amp;page=2', false);
    }

    public function test_saringan_petugas(): void
    {
        $petugas = User::factory()->petugas()->create();
        $saya = Ticket::factory()->handledBy($petugas)->create(['subject' => 'Printer macet']);
        $belum = Ticket::factory()->create(['subject' => 'Proyektor redup', 'priority' => 'mendesak']);
        $selesai = Ticket::factory()->status(TicketStatus::Selesai)->create(['subject' => 'Email pulih']);
        $this->actingAs($petugas);

        $this->assertDaftar([], [$saya, $belum]);
        $this->assertDaftar(['status' => 'semua'], [$saya, $belum, $selesai]);
        $this->assertDaftar(['status' => 'selesai'], [$selesai]);
        $this->assertDaftar(['penanganan' => 'saya'], [$saya]);
        $this->assertDaftar(['penanganan' => 'belum'], [$belum]);
        $this->assertDaftar(['prioritas' => 'mendesak'], [$belum]);
        $this->assertDaftar(['cari' => 'printer'], [$saya]);
        $this->assertDaftar(['cari' => $belum->number], [$belum]);
        $this->assertDaftar(['cari' => '%'], []);
        $this->assertDaftar(['status' => 'ngawur', 'prioritas' => ['x']], [$saya, $belum]);
    }

    /** @param list<Ticket> $expected */
    private function assertDaftar(array $query, array $expected): void
    {
        $this->get(route('tickets.index', $query))->assertOk()->assertViewHas('tickets', function ($tickets) use ($expected) {
            $this->assertEqualsCanonicalizing(array_column($expected, 'id'), $tickets->pluck('id')->all());

            return true;
        });
    }

    private function hitungQuery(): int
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $this->get(route('tickets.index'))->assertOk();

        return count(DB::getQueryLog());
    }
}
