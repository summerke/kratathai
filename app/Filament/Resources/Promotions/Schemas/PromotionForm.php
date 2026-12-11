<?php

namespace App\Filament\Resources\Promotions\Schemas;

use App\Filament\Forms\MoneyInput;
use App\Models\Dish;
use App\Support\Money;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PromotionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->description(__('The promotion prices apply to orders for a time slot within these dates, also when ordered earlier.'))
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        TextInput::make('name')
                            ->label(__('Name'))
                            ->placeholder(__('e.g. December offer'))
                            ->helperText(__('Shown to guests next to the price.'))
                            ->required()
                            ->maxLength(60)
                            ->columnSpan(2),
                        Toggle::make('is_active')->label(__('Active'))->default(true)->inline(false),
                        DatePicker::make('starts_on')->label(__('From'))->required()->native(false)->displayFormat('j F Y'),
                        DatePicker::make('ends_on')->label(__('Until and including'))->required()->native(false)->displayFormat('j F Y')->afterOrEqual('starts_on'),
                    ]),
                Section::make(__('Promotion prices'))
                    ->columnSpanFull()
                    ->schema([
                        Repeater::make('items')
                            ->hiddenLabel()
                            ->relationship()
                            ->columns(2)
                            ->minItems(1)
                            ->addActionLabel(__('Add dish'))
                            ->schema([
                                Select::make('dish_id')
                                    ->label(__('Dish'))
                                    ->options(fn (): array => Dish::query()->active()->orderBy('name')->pluck('name', 'id')->all())
                                    ->searchable()
                                    ->required()
                                    ->live()
                                    ->distinct()
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems(),
                                MoneyInput::make('price')
                                    ->label(__('Promotion price'))
                                    ->helperText(fn (Get $get): ?string => ($dish = Dish::query()->find($get('dish_id')))
                                        ? __('Normal price :price. Chosen options are added on top.', ['price' => Money::format($dish->price)])
                                        : null)
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
