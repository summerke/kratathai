<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * How hot a dish is, as Krata Thai marks it on the menu. The value is the number of chilies shown.
 */
enum SpiceLevel: int implements HasLabel
{
    case NoChili = 0;
    case Mild = 1;
    case LightlySpicy = 2;
    case Spicy = 3;
    case ExtraSpicy = 4;

    public function getLabel(): string
    {
        return match ($this) {
            self::NoChili => __('Mild, no chili'),
            self::Mild => __('Mild'),
            self::LightlySpicy => __('Lightly spicy'),
            self::Spicy => __('Spicy'),
            self::ExtraSpicy => __('Extra spicy'),
        };
    }

    public function chilies(): int
    {
        return max(0, $this->value - 1);
    }
}
