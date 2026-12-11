<?php

namespace Database\Factories;

use App\Enums\FulfilmentType;
use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TimeSlot>
 */
class TimeSlotFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => today()->toDateString(),
            'time' => '18:00',
            'type' => FulfilmentType::Pickup,
            'capacity_override' => null,
            'is_closed' => false,
        ];
    }
}
