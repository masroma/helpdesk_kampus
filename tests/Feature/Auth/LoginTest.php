<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function logins(): array
    {
        return [
            'petugas dengan email' => ['petugas@example.com', 'petugas'],
            'petugas dengan NIP' => ['P0001', 'petugas'],
            'pegawai dengan email' => ['pegawai@example.com', 'pegawai'],
            'pegawai dengan NIP' => ['P0002', 'pegawai'],
            'mahasiswa dengan email' => ['Mahasiswa@Example.com', 'mahasiswa'],
            'mahasiswa dengan NIM' => [' m0001 ', 'mahasiswa'],
        ];
    }

    #[DataProvider('logins')]
    public function test_akun_contoh_bisa_masuk(string $login, string $role): void
    {
        $this->seed(UserSeeder::class);

        $this->post(route('login.store'), ['login' => $login, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertSame($role, auth()->user()->role->value);
        $this->get(route('dashboard'))->assertOk()->assertSee(auth()->user()->name);
    }

    public function test_halaman_login_bisa_dibuka(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('name="login"', false);
    }

    public function test_kata_sandi_salah_ditolak(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['login' => $user->email, 'password' => 'salah'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_masuk(): void
    {
        $user = User::factory()->nonaktif()->create();

        $this->post(route('login.store'), ['login' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_akun_yang_dinonaktifkan_langsung_dikeluarkan(): void
    {
        $user = User::factory()->nonaktif()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_percobaan_masuk_dibatasi(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), ['login' => $user->email, 'password' => 'salah']);
        }

        $this->post(route('login.store'), ['login' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_pengguna_bisa_keluar(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_akun_contoh_tidak_dibuat_di_produksi(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        (new UserSeeder)->run();

        $this->assertDatabaseCount('users', 0);
    }
}
