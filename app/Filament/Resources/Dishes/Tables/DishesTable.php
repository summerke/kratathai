<?php

namespace App\Filament\Resources\Dishes\Tables;

use App\Models\Dish;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class DishesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->defaultGroup('category.name')
            ->columns([
                ImageColumn::make('image_path')->label('')->disk('public')->square()->imageSize(40),
                TextColumn::make('name')
                    ->label(__('Name'))
                    ->searchable()
                    ->weight('medium')
                    ->description(fn (Dish $record): ?string => $record->optionGroups->pluck('name')->join(', ') ?: null),
                TextColumn::make('price')->label(__('Price'))->money('EUR', divideBy: 100),
                TextColumn::make('labels')->label(__('Labels'))->badge()->toggleable(),
                TextColumn::make('sold_out_on')
                    ->label(__('Today'))
                    ->state(fn (Dish $record): string => $record->isSoldOutToday() ? __('Sold out') : __('Available'))
                    ->badge()
                    ->color(fn (Dish $record): string => $record->isSoldOutToday() ? 'danger' : 'success'),
                ToggleColumn::make('is_active')->label(__('On the menu')),
            ])
            ->modifyQueryUsing(fn ($query) => $query->with('optionGroups'))
            ->filters([
                SelectFilter::make('category')->label(__('Category'))->relationship('category', 'name'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('toggleSoldOut')
                    ->label(fn (Dish $record): string => $record->isSoldOutToday() ? __('Available again') : __('Sold out today'))
                    ->icon(fn (Dish $record): string => $record->isSoldOutToday() ? 'heroicon-o-arrow-uturn-left' : 'heroicon-o-no-symbol')
                    ->color(fn (Dish $record): string => $record->isSoldOutToday() ? 'success' : 'danger')
                    ->action(function (Dish $record): void {
                        $record->update(['sold_out_on' => $record->isSoldOutToday() ? null : today()]);
                        Notification::make()->title($record->isSoldOutToday() ? __(':dish is sold out today', ['dish' => $record->name]) : __(':dish is available again', ['dish' => $record->name]))->success()->send();
                    }),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
