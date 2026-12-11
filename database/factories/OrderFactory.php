<?php

namespace Database\Factories;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\TimeSlot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(1500, 6000);

        return [
            'status' => OrderStatus::Pending,
            'payment_status' => PaymentStatus::Open,
            'fulfilment_type' => FulfilmentType::Pickup,
            'time_slot_id' => fn (array $attributes): int => TimeSlot::query()->createOrFirst([
                'date' => $attributes['slot_date'] ?? today()->toDateString(),
                'time' => $attributes['slot_time'] ?? '18:00',
                'type' => $attributes['fulfilment_type'] ?? FulfilmentType::Pickup,
            ])->id,
            'slot_date' => today()->toDateString(),
            'slot_time' => '18:00',
            'capacity_weight' => 1,
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => '0612345678',
            'subtotal' => $subtotal,
            'delivery_cost' => 0,
            'tip' => 0,
            'total' => $subtotal,
            'vat_total' => (int) round($subtotal * 9 / 109),
            'mollie_payment_id' => 'tr_'.fake()->bothify('??########'),
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (): array => [
            'status' => OrderStatus::Paid,
            'payment_status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ]);
    }

    public function inSlot(string $date, string $time, FulfilmentType $type = FulfilmentType::Pickup): static
    {
        return $this->state(fn (): array => ['slot_date' => $date, 'slot_time' => $time, 'fulfilment_type' => $type]);
    }

    public function delivery(): static
    {
        return $this->state(fn (): array => [
            'fulfilment_type' => FulfilmentType::Delivery,
            'street' => 'Kerkstraat',
            'house_number' => '12',
            'postal_code' => '5711AB',
            'city' => 'Someren',
        ]);
    }
}
