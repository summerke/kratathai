<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Confirmed → Arrived or NoShow; Cancelled by the guest or the restaurant.
 */
enum ReservationStatus: string implements HasColor, HasLabel
{
    case Confirmed = 'confirmed';
    case Arrived = 'arrived';
    case NoShow = 'no_show';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Confirmed => __('Confirmed'),
            self::Arrived => __('Arrived'),
            self::NoShow => __('No-show'),
            self::Cancelled => __('Cancelled'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Confirmed => 'info',
            self::Arrived => 'success',
            self::NoShow => 'warning',
            self::Cancelled => 'gray',
        };
    }

    /**
     * Whether the reservation still takes seats in its time slot.
     */
    public function takesSeats(): bool
    {
        return $this !== self::Cancelled;
    }
}
