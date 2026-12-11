<?php

namespace App\Filament\Resources\DeliveryZones\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class DeliveryZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')->label(__('Name'))->weight('medium')->description(fn ($record): string => $record->postal_codes),
                TextColumn::make('minimum_order')->label(__('Minimum order'))->money('EUR', divideBy: 100),
                TextColumn::make('delivery_cost')->label(__('Delivery cost'))->money('EUR', divideBy: 100),
                TextColumn::make('free_delivery_from')->label(__('Free from'))->money('EUR', divideBy: 100)->placeholder('—'),
                ToggleColumn::make('is_active')->label(__('Active')),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
