<?php

namespace App\Filament\Resources\Promotions\Tables;

use App\Models\Promotion;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PromotionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('starts_on', 'desc')
            ->modifyQueryUsing(fn ($query) => $query->with('items.dish'))
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->weight('medium')
                    ->description(fn (Promotion $record): string => $record->items->map(fn ($item): string => $item->dish?->name ?? '—')->join(', ')),
                TextColumn::make('starts_on')
                    ->label(__('Period'))
                    ->state(fn (Promotion $record): string => $record->periodLabel())
                    ->sortable(),
                TextColumn::make('state')
                    ->label(__('Status'))
                    ->state(fn (Promotion $record): string => match (true) {
                        ! $record->is_active => __('Off'),
                        $record->ends_on->lt(today()) => __('Ended'),
                        $record->starts_on->gt(today()) => __('Planned'),
                        default => __('Running'),
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        __('Running') => 'success',
                        __('Planned') => 'info',
                        default => 'gray',
                    }),
                ToggleColumn::make('is_active')->label(__('Active')),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
