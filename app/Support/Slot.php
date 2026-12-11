<?php

namespace App\Support;

use App\Enums\FulfilmentType;
use Carbon\CarbonImmutable;

/**
 * One calculated pickup slot or delivery moment with its occupancy at the time it was calculated.
 */
final class Slot
{
    public function __construct(
        public readonly CarbonImmutable $startsAt,
        public readonly FulfilmentType $type,
        public readonly int $capacity,
        public readonly int $booked,
        public readonly bool $isClosed,
        public readonly bool $isTooSoon,
        public readonly bool $hasOverride = false,
    ) {}

    public function date(): string
    {
        return $this->startsAt->toDateString();
    }

    public function time(): string
    {
        return $this->startsAt->format('H:i');
    }

    public function remaining(): int
    {
        return max(0, $this->capacity - $this->booked);
    }

    public function isFull(): bool
    {
        return $this->remaining() === 0;
    }

    /**
     * Whether an order of this weight (1, or its kitchen points) still fits.
     */
    public function canTake(int $weight = 1): bool
    {
        return ! $this->isClosed && ! $this->isTooSoon && $this->remaining() >= max(1, $weight);
    }

    /**
     * @return array{date: string, time: string, type: string, capacity: int, booked: int, remaining: int, is_closed: bool, is_too_soon: bool, has_override: bool}
     */
    public function toArray(): array
    {
        return [
            'date' => $this->date(),
            'time' => $this->time(),
            'type' => $this->type->value,
            'capacity' => $this->capacity,
            'booked' => $this->booked,
            'remaining' => $this->remaining(),
            'is_closed' => $this->isClosed,
            'is_too_soon' => $this->isTooSoon,
            'has_override' => $this->hasOverride,
        ];
    }
}
