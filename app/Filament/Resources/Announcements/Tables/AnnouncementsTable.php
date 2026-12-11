<?php

namespace App\Filament\Resources\Announcements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                TextColumn::make('title')
                    ->label(__('Title'))
                    ->searchable()
                    ->weight('medium')
                    ->description(fn ($record): ?string => $record->body),
                TextColumn::make('display')
                    ->label(__('Show as'))
                    ->badge(),
                TextColumn::make('type')
                    ->label(__('Type'))
                    ->badge(),
                TextColumn::make('starts_at')
                    ->label(__('From'))
                    ->dateTime('d-m-Y H:i')
                    ->placeholder('—'),
                TextColumn::make('ends_at')
                    ->label(__('Until'))
                    ->dateTime('d-m-Y H:i')
                    ->placeholder('—'),
                ToggleColumn::make('is_active')
                    ->label(__('Active')),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
