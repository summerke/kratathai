<?php

namespace App\Filament\Resources\OptionGroups\Schemas;

use App\Enums\Allergen;
use App\Filament\Forms\MoneyInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OptionGroupForm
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
                            ->label(__('Name for the guest'))
                            ->placeholder(__('e.g. Size, Sauce, Extras'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('internal_name')
                            ->label(__('Internal name'))
                            ->helperText(__('Tells apart groups with the same name, e.g. "Sauce (fries)".'))
                            ->maxLength(255),
                        TextInput::make('min_choices')
                            ->label(__('Minimum to choose'))
                            ->helperText(__('0 = optional'))
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        TextInput::make('max_choices')
                            ->label(__('Maximum to choose'))
                            ->helperText(__('Empty = no limit. 1 = choose one.'))
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->gte('min_choices'),
                    ]),
                Section::make(__('Options'))
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('options')
                            ->hiddenLabel()
                            ->relationship()
                            ->orderColumn('sort_order')
                            ->columns(3)
                            ->minItems(1)
                            ->addActionLabel(__('Add option'))
                            ->schema([
                                TextInput::make('name')->label(__('Name'))->required()->maxLength(255),
                                MoneyInput::make('price')->label(__('Extra price'))->default(0),
                                Toggle::make('is_active')->label(__('Available'))->default(true)->inline(false),
                                Select::make('allergens')
                                    ->label(__('Allergens of this option'))
                                    ->helperText(__('Added to the allergens of the dish when the guest chooses this, e.g. eggs and mustard in mayonnaise.'))
                                    ->options(Allergen::class)
                                    ->multiple()
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
