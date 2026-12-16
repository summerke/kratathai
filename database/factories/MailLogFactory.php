<?php

namespace Database\Factories;

use App\Enums\MailStatus;
use App\Mail\OrderConfirmation;
use App\Models\MailLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MailLog>
 */
class MailLogFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'status' => MailStatus::Sent,
            'type' => OrderConfirmation::class,
            'recipient' => fake()->safeEmail(),
            'subject' => fake()->sentence(),
        ];
    }

    public function failed(): static
    {
        return $this->state(['status' => MailStatus::Failed, 'error' => 'Connection timed out']);
    }
}
