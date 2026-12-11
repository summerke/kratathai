<?php

namespace Database\Factories;

use App\Models\OptionGroup;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OptionGroup>
 */
class OptionGroupFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Size', 'Sauce', 'Extras']),
            'min_choices' => 0,
            'max_choices' => null,
        ];
    }

    public function exactlyOne(): static
    {
        return $this->state(fn (): array => ['min_choices' => 1, 'max_choices' => 1]);
    }
}
