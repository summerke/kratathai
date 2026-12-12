<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

/**
 * Pending → Paid → InKitchen → ReadyForPickup / OutForDelivery → Completed; Cancelled from any step.
 */
enum OrderStatus: string implements HasColor, HasLabel
{
    case Pending = 'pending';
    case Paid = 'paid';
    case InKitchen = 'in_kitchen';
    case ReadyForPickup = 'ready_for_pickup';
    case OutForDelivery = 'out_for_delivery';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function getLabel(): string
    {
        return match ($this) {
            self::Pending => __('Awaiting payment'),
            self::Paid => __('Received'),
            self::InKitchen => __('In the kitchen'),
            self::ReadyForPickup => __('Ready for pickup'),
            self::OutForDelivery => __('Out for delivery'),
            self::Completed => __('Completed'),
            self::Cancelled => __('Cancelled'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Pending => 'gray',
            self::Paid => 'danger',
            self::InKitchen => 'warning',
            self::ReadyForPickup, self::OutForDelivery => 'info',
            self::Completed => 'success',
            self::Cancelled => 'gray',
        };
    }

    /**
     * Text for the button that moves an order into this status, e.g. on the kitchen screen.
     * Worded as what the staff does, so a button is not mistaken for the order's current status.
     */
    public function actionLabel(FulfilmentType $type): string
    {
        return match ($this) {
            self::InKitchen => __('Start preparing'),
            self::ReadyForPickup => __('Mark ready for pickup'),
            self::OutForDelivery => __('Hand to the driver'),
            self::Completed => $type === FulfilmentType::Delivery ? __('Mark as delivered') : __('Mark as picked up'),
            default => $this->getLabel(),
        };
    }

    /**
     * The step after this one, or null at the end of the flow.
     */
    public function next(FulfilmentType $type): ?self
    {
        return match ($this) {
            self::Paid => self::InKitchen,
            self::InKitchen => $type === FulfilmentType::Pickup ? self::ReadyForPickup : self::OutForDelivery,
            self::ReadyForPickup, self::OutForDelivery => self::Completed,
            default => null,
        };
    }

    /**
     * Statuses the kitchen screen shows.
     *
     * @return list<self>
     */
    public static function open(): array
    {
        return [self::Paid, self::InKitchen, self::ReadyForPickup, self::OutForDelivery];
    }
}
