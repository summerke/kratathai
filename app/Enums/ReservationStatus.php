<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Pending (when the restaurant confirms reservations) → Confirmed or Declined; Confirmed → Arrived or NoShow;
 * Cancelled by the guest or the restaurant.
 */
enum ReservationStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Declined = 'declined';
    case Arrived = 'arrived';
    case NoShow = 'no_show';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => __('Awaiting confirmation'),
            self::Confirmed => __('Confirmed'),
            self::Declined => __('Declined'),
            self::Arrived => __('Arrived'),
            self::NoShow => __('No-show'),
            self::Cancelled => __('Cancelled'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'warning',
            self::Confirmed => 'info',
            self::Declined => 'danger',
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
        return $this !== self::Cancelled && $this !== self::Declined;
    }
}
