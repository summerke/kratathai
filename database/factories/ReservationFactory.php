<?php

namespace Database\Factories;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => ReservationStatus::Confirmed,
            'date' => today()->addDay()->toDateString(),
            'time' => '18:00',
            'party_size' => 2,
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => '0612345678',
        ];
    }

    public function cancelled(): static
    {
        return $this->state(fn (): array => ['status' => ReservationStatus::Cancelled, 'cancelled_at' => now()]);
    }
}
