<?php

namespace Database\Factories;

use App\Models\DeliveryZone;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeliveryZone>
 */
class DeliveryZoneFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->city(),
            'postal_codes' => '5711-5715',
            'minimum_order' => 1500,
            'delivery_cost' => 250,
            'free_delivery_from' => null,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
