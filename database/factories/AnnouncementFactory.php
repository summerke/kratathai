<?php

namespace Database\Factories;

use App\Enums\AnnouncementDisplay;
use App\Enums\AnnouncementType;
use App\Models\Announcement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Announcement>
 */
class AnnouncementFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'body' => null,
            'type' => AnnouncementType::Info,
            'display' => AnnouncementDisplay::Banner,
            'is_active' => true,
            'is_dismissible' => true,
        ];
    }

    public function popup(): static
    {
        return $this->state(fn (): array => ['display' => AnnouncementDisplay::Popup]);
    }
}
