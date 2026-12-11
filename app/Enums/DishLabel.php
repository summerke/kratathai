<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum DishLabel: string implements HasColor, HasLabel
{
    case Vegetarian = 'vegetarian';
    case Vegan = 'vegan';
    case Spicy = 'spicy';
    case New = 'new';

    public function getLabel(): string
    {
        return match ($this) {
            self::Vegetarian => __('Vegetarian'),
            self::Vegan => __('Vegan'),
            self::Spicy => __('Spicy'),
            self::New => __('New'),
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Vegetarian, self::Vegan => 'success',
            self::Spicy => 'danger',
            self::New => 'info',
        };
    }
}
