<?php

namespace App\Filament\Resources\DeliveryZones\Schemas;

use App\Filament\Forms\MoneyInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeliveryZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextInput::make('name')->label(__('Name'))->placeholder(__('e.g. Someren centre'))->required()->maxLength(255)->columnSpan(2),
                        Toggle::make('is_active')->label(__('Active'))->default(true)->inline(false),
                        Textarea::make('postal_codes')
                            ->label(__('Postal codes'))
                            ->helperText(__('Separate with commas: a number (5711), a range (5711-5715) or a full postal code (5721AB).'))
                            ->placeholder('5711-5715, 5721')
                            ->rows(2)
                            ->required()
                            ->regex('/^\s*(\d{4}(-\d{4}|\s?[A-Za-z]{2})?)(\s*[,;\s]\s*\d{4}(-\d{4}|\s?[A-Za-z]{2})?)*\s*$/')
                            ->columnSpanFull(),
                        MoneyInput::make('minimum_order')->label(__('Minimum order'))->default(0)->required(),
                        MoneyInput::make('delivery_cost')->label(__('Delivery cost'))->default(0)->required(),
                        MoneyInput::make('free_delivery_from')->label(__('Free delivery from'))->helperText(__('Leave empty for never.')),
                    ]),
            ]);
    }
}
