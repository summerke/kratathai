<?php

namespace App\Filament\Resources\MenuCardSections\Schemas;

use App\Enums\SpiceLevel;
use App\Filament\Forms\MoneyInput;
use App\Support\Money;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MenuCardSectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Heading'))
                            ->placeholder(__('e.g. Starters'))
                            ->required()
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label(__('Visible on the menu card'))
                            ->default(true)
                            ->inline(false),
                        Textarea::make('description')
                            ->label(__('Text under the heading'))
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Section::make(__('Dishes and drinks'))
                    ->description(__('Drag to change the order.'))
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('items')
                            ->relationship()
                            ->hiddenLabel()
                            ->orderColumn('sort_order')
                            ->reorderableWithDragAndDrop()
                            ->collapsible()
                            ->cloneable()
                            ->addActionLabel(__('Add a dish or drink'))
                            ->itemLabel(fn (array $state): string => trim(($state['code'] ?? '').' '.($state['name'] ?? '')).(filled($state['price'] ?? null) ? ' · '.Money::format(Money::fromDecimal($state['price'])) : ''))
                            ->columns(6)
                            ->schema([
                                TextInput::make('code')->label(__('Number'))->placeholder('HK1')->maxLength(20)->columnSpan(1),
                                TextInput::make('name')->label(__('Name'))->required()->maxLength(255)->columnSpan(3),
                                MoneyInput::make('price')->label(__('Price'))->columnSpan(2),
                                Textarea::make('description')->label(__('Description'))->rows(2)->columnSpan(4),
                                TextInput::make('price_note')->label(__('Price note'))->placeholder(__('e.g. per bottle € 22.00'))->maxLength(255)->columnSpan(2),
                                Select::make('spice_level')->label(__('Spiciness'))->options(SpiceLevel::class)->placeholder(__('Not stated'))->columnSpan(2),
                                Toggle::make('is_vegetarian')->label(__('Vegetarian'))->inline(false)->columnSpan(2),
                                Toggle::make('is_active')->label(__('Visible'))->default(true)->inline(false)->columnSpan(2),
                            ]),
                    ]),
            ]);
    }
}
