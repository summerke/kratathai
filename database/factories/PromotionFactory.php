<?php

namespace Database\Factories;

use App\Models\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Promotion>
 */
class PromotionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Decemberactie',
            'starts_on' => today()->startOfMonth()->toDateString(),
            'ends_on' => today()->endOfMonth()->toDateString(),
            'is_active' => true,
        ];
    }
}
