<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Mirrors the Mollie payment statuses the shop acts on.
 */
enum PaymentStatus: string implements HasColor, HasLabel
{
    case Open = 'open';
    case Paid = 'paid';
    case Failed = 'failed';
    case Expired = 'expired';
    case Canceled = 'canceled';
    case Refunded = 'refunded';

    public function getLabel(): string
    {
        return match ($this) {
            self::Open => __('Open'),
            self::Paid => __('Paid'),
            self::Failed => __('Failed'),
            self::Expired => __('Expired'),
            self::Canceled => __('Canceled'),
            self::Refunded => __('Refunded'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Open => 'gray',
            self::Paid => 'success',
            self::Failed, self::Expired, self::Canceled => 'danger',
            self::Refunded => 'warning',
        };
    }

    public function isFinalFailure(): bool
    {
        return in_array($this, [self::Failed, self::Expired, self::Canceled], true);
    }
}
