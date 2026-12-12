<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * How the guest pays: online through Mollie, or in cash or by card when the order is handed over.
 * Cash is only possible when picking up; which methods are offered is set per fulfilment type in the settings.
 */
enum PaymentMethod: string implements HasLabel
{
    case Online = 'online';
    case Cash = 'cash';
    case Card = 'card';

    public function getLabel(): string
    {
        return match ($this) {
            self::Online => __('Online (iDEAL and more)'),
            self::Cash => __('Cash'),
            self::Card => __('Card'),
        };
    }

    /**
     * The method as the guest reads it for their order, e.g. "Card on delivery".
     */
    public function labelFor(FulfilmentType $type): string
    {
        return match ($this) {
            self::Online => __('Paid online'),
            self::Cash => __('Cash on pickup'),
            self::Card => $type === FulfilmentType::Delivery ? __('Card on delivery') : __('Card on pickup'),
        };
    }

    public function isPaidOnHandover(): bool
    {
        return $this !== self::Online;
    }

    public function isPossibleFor(FulfilmentType $type): bool
    {
        return $this !== self::Cash || $type === FulfilmentType::Pickup;
    }
}
