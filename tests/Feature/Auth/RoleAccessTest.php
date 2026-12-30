<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Database\Eloquent\MassAssignmentException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'auth', 'role:petugas'])->get('/_tes/petugas', fn () => 'ok');
        Route::middleware(['web', 'auth', 'role:pegawai,mahasiswa'])->get('/_tes/pelapor', fn () => 'ok');
    }

    /**
     * @return array<string, array{string, int, int}>
     */
    public static function access(): array
    {
        return [
            'petugas' => ['petugas', 200, 403],
            'pegawai' => ['pegawai', 403, 200],
            'mahasiswa' => ['mahasiswa', 403, 200],
        ];
    }

    #[DataProvider('access')]
    public function test_rute_dibatasi_per_peran(string $role, int $petugasStatus, int $pelaporStatus): void
    {
        $this->actingAs(User::factory()->{$role}()->create());

        $this->get('/_tes/petugas')->assertStatus($petugasStatus);
        $this->get('/_tes/pelapor')->assertStatus($pelaporStatus);
    }

    public function test_tamu_harus_masuk_dulu(): void
    {
        $this->get('/_tes/petugas')->assertRedirect(route('login'));
    }

    public function test_peran_tidak_bisa_diisi_massal(): void
    {
        $this->expectException(MassAssignmentException::class);

        new User(['name' => 'Tes', 'role' => 'petugas']);
    }
}
