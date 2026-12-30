<?php

namespace Database\Factories;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Ticket> */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->mahasiswa(),
            'category_id' => TicketCategory::factory(),
            'subject' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'last_activity_at' => now(),
        ];
    }

    public function handledBy(User $petugas): static
    {
        return $this->state(['assigned_to' => $petugas->id, 'status' => TicketStatus::Diproses]);
    }

    public function status(TicketStatus $status): static
    {
        return $this->state(['status' => $status]);
    }
}
