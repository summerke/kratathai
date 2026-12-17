<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PaymentProvider: string implements HasLabel
{
    case Mollie = 'mollie';
    case PayNl = 'paynl';

    public function getLabel(): string
    {
        return match ($this) {
            self::Mollie => 'Mollie',
            self::PayNl => 'Pay.nl',
        };
    }
}
