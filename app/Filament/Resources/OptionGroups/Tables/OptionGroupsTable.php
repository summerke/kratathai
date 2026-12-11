<?php

namespace App\Filament\Resources\OptionGroups\Tables;

use App\Models\OptionGroup;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OptionGroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable(['name', 'internal_name'])
                    ->weight('medium')
                    ->description(fn (OptionGroup $record): ?string => $record->internal_name),
                TextColumn::make('choice')
                    ->label(__('Choice'))
                    ->state(fn (OptionGroup $record): string => $record->choiceHint()),
                TextColumn::make('options.name')
                    ->label(__('Options'))
                    ->listWithLineBreaks()
                    ->limitList(4)
                    ->expandableLimitedList(),
                TextColumn::make('dishes_count')
                    ->label(__('Dishes'))
                    ->counts('dishes'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
