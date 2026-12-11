<?php

namespace App\Filament\Forms;

use App\Support\Money;
use Filament\Forms\Components\TextInput;

/**
 * Euro input for amounts stored as integer cents.
 */
class MoneyInput
{
    public static function make(string $name): TextInput
    {
        return TextInput::make($name)
            ->numeric()
            ->minValue(0)
            ->step(0.01)
            ->prefix('€')
            ->formatStateUsing(fn (mixed $state): ?string => blank($state) ? null : Money::toDecimalString((int) $state))
            ->dehydrateStateUsing(fn (mixed $state): ?int => Money::fromDecimal($state));
    }
}
