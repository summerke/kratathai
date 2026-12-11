<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AnnouncementType: string implements HasColor, HasLabel
{
    case Info = 'info';
    case Success = 'success';
    case Warning = 'warning';
    case Danger = 'danger';

    public function getLabel(): string
    {
        return match ($this) {
            self::Info => __('Information'),
            self::Success => __('Promotion'),
            self::Warning => __('Warning'),
            self::Danger => __('Important'),
        };
    }

    public function getColor(): string
    {
        return $this->value;
    }
}
