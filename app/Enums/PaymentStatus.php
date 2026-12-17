<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * The payment statuses the shop acts on, named as Mollie does (Pay.nl codes are mapped onto them), plus PayOnHandover for an order paid in cash or by card when it is handed over.
 */
enum PaymentStatus: string implements HasColor, HasLabel
{
    case Open = 'open';
    case Paid = 'paid';
    case Failed = 'failed';
    case Expired = 'expired';
    case Canceled = 'canceled';
    case Refunded = 'refunded';
    case PayOnHandover = 'pay_on_handover';

    public function getLabel(): string
    {
        return match ($this) {
            self::Open => __('Open'),
            self::Paid => __('Paid'),
            self::Failed => __('Failed'),
            self::Expired => __('Expired'),
            self::Canceled => __('Canceled'),
            self::Refunded => __('Refunded'),
            self::PayOnHandover => __('To be paid on handover'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Open => 'gray',
            self::Paid => 'success',
            self::Failed, self::Expired, self::Canceled => 'danger',
            self::Refunded, self::PayOnHandover => 'warning',
        };
    }

    /**
     * Statuses of an order the kitchen makes: paid online, or to be paid when it is handed over.
     *
     * @return list<self>
     */
    public static function confirmed(): array
    {
        return [self::Paid, self::PayOnHandover];
    }

    public function isFinalFailure(): bool
    {
        return in_array($this, [self::Failed, self::Expired, self::Canceled], true);
    }
}
