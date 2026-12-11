<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Dish;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Dish>
 */
class DishFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => Str::ucfirst(fake()->unique()->words(2, true)),
            'description' => fake()->sentence(),
            'price' => fake()->numberBetween(450, 2450),
            'vat_rate' => 9,
            'labels' => [],
            'allergens' => [],
            'allows_note' => true,
            'kitchen_points' => 1,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function soldOutToday(): static
    {
        return $this->state(fn (): array => ['sold_out_on' => today()]);
    }
}
