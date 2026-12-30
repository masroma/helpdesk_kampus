<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'nomor_induk' => fake()->unique()->numerify('##########'),
            'role' => UserRole::Mahasiswa,
            'unit' => 'Teknik Informatika',
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function pegawai(): static
    {
        return $this->state(['role' => UserRole::Pegawai, 'unit' => 'Biro Akademik']);
    }

    public function mahasiswa(): static
    {
        return $this->state(['role' => UserRole::Mahasiswa]);
    }

    public function petugas(): static
    {
        return $this->state(['role' => UserRole::Petugas, 'unit' => 'Helpdesk']);
    }

    public function nonaktif(): static
    {
        return $this->state(['is_active' => false]);
    }
}
