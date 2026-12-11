<?php

namespace App\Filament\Resources\Categories\Tables;

use App\Models\Category;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class CategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->weight('medium')
                    ->description(fn (Category $record): ?string => $record->hasDaypart() ? "{$record->available_from} – {$record->available_until}" : null),
                TextColumn::make('dishes_count')
                    ->label(__('Dishes'))
                    ->counts('dishes'),
                ToggleColumn::make('is_active')
                    ->label(__('Visible')),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
