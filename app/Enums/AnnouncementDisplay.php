<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Where an announcement appears in the shop.
 */
enum AnnouncementDisplay: string implements HasLabel
{
    case Banner = 'banner';
    case Popup = 'popup';

    public function getLabel(): string
    {
        return match ($this) {
            self::Banner => __('Bar at the top'),
            self::Popup => __('Popup'),
        };
    }
}
