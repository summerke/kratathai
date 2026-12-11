<?php

namespace App\Filament\Resources\MenuCardSections\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class MenuCardSectionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('name')
                    ->label(__('Heading'))
                    ->searchable()
                    ->weight('medium'),
                TextColumn::make('items_count')
                    ->label(__('Dishes and drinks'))
                    ->counts('items'),
                ToggleColumn::make('is_active')
                    ->label(__('Visible')),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
