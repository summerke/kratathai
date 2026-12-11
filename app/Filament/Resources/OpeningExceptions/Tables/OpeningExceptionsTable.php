<?php

namespace App\Filament\Resources\OpeningExceptions\Tables;

use App\Models\OpeningException;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;

class OpeningExceptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('date')
            ->columns([
                TextColumn::make('date')->label(__('Date'))->date('l j F Y')->weight('medium'),
                TextColumn::make('hours')
                    ->label(__('Hours'))
                    ->state(fn (OpeningException $record): string => $record->is_closed ? __('Closed') : "{$record->opens} – {$record->closes}")
                    ->badge()
                    ->color(fn (OpeningException $record): string => $record->is_closed ? 'danger' : 'info'),
                TextColumn::make('note')->label(__('Note'))->placeholder('—'),
            ])
            ->filters([
                Filter::make('upcoming')->label(__('Upcoming'))->query(fn ($query) => $query->whereDate('date', '>=', today()))->default(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
