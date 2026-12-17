<?php

namespace App\Enums;

use App\Services\ShopSettings;
use Filament\Support\Contracts\HasLabel;

/**
 * How the guest pays: online through the payment provider, or in cash or by card when the order is handed over.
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

    /**
     * The choice at checkout, e.g. "Pay by card on pickup".
     */
    public function checkoutTitle(FulfilmentType $type): string
    {
        return match ($this) {
            self::Online => __('Pay online now'),
            self::Cash => __('Pay in cash on pickup'),
            self::Card => $type === FulfilmentType::Delivery ? __('Pay by card at the door') : __('Pay by card on pickup'),
        };
    }

    /**
     * One line under the choice at checkout that tells the guest what to expect.
     */
    public function checkoutDescription(FulfilmentType $type): string
    {
        return match ($this) {
            self::Online => __('With iDEAL, a card and more, safely through :provider.', ['provider' => app(ShopSettings::class)->paymentProvider()->getLabel()]),
            self::Cash => __('You pay at the counter when you collect your order.'),
            self::Card => $type === FulfilmentType::Delivery ? __('Our driver brings a card terminal.') : __('With your debit card or contactless at the counter.'),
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
