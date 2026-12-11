<?php

namespace App\Filament\Resources\Dishes\Schemas;

use App\Enums\Allergen;
use App\Enums\DishLabel;
use App\Filament\Forms\MoneyInput;
use App\Models\OptionGroup;
use App\Services\ShopSettings;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DishForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Group::make()
                            ->columnSpan(2)
                            ->schema([
                                Section::make()
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('name')->label(__('Name'))->required()->maxLength(255),
                                        Select::make('category_id')
                                            ->label(__('Category'))
                                            ->relationship('category', 'name')
                                            ->required()
                                            ->preload(),
                                        Textarea::make('description')->label(__('Description'))->rows(3)->columnSpanFull(),
                                        MoneyInput::make('price')->label(__('Price incl. VAT'))->required(),
                                        Select::make('vat_rate')
                                            ->label(__('VAT'))
                                            ->options([9 => __('9% (food and soft drinks)'), 21 => __('21% (alcohol)')])
                                            ->default(9)
                                            ->required(),
                                    ]),
                                Section::make(__('Choices'))
                                    ->description(__('Option groups the guest chooses from, e.g. size or sauce. Manage them under Option groups.'))
                                    ->schema([
                                        Select::make('optionGroups')
                                            ->label(__('Option groups'))
                                            ->relationship('optionGroups', 'name')
                                            ->getOptionLabelFromRecordUsing(fn (OptionGroup $record): string => $record->adminLabel())
                                            ->multiple()
                                            ->preload(),
                                        Repeater::make('ingredients')
                                            ->label(__('Ingredients the guest can leave out'))
                                            ->helperText(__('Only for this dish, e.g. lettuce, tomato and onion on a burger. The guest sees "No lettuce".'))
                                            ->relationship()
                                            ->orderColumn('sort_order')
                                            ->simple(TextInput::make('name')->required()->maxLength(100))
                                            ->addActionLabel(__('Add ingredient'))
                                            ->defaultItems(0),
                                        Toggle::make('allows_note')
                                            ->label(__('Guest can add a note'))
                                            ->helperText(__('e.g. "no onion"')),
                                    ]),
                                Section::make(__('Labels and allergens'))
                                    ->schema([
                                        CheckboxList::make('labels')->label(__('Labels'))->options(DishLabel::class)->columns(4),
                                        CheckboxList::make('allergens')->label(__('Allergens'))->options(Allergen::class)->columns(3),
                                    ]),
                            ]),
                        Group::make()
                            ->columnSpan(1)
                            ->schema([
                                Section::make(__('Availability'))
                                    ->schema([
                                        Toggle::make('is_active')->label(__('On the menu'))->default(true),
                                        Toggle::make('is_sold_out_today')
                                            ->label(__('Sold out today'))
                                            ->helperText(__('Switches back by itself tomorrow.'))
                                            ->formatStateUsing(fn ($record): bool => (bool) $record?->isSoldOutToday())
                                            ->dehydrated(false)
                                            ->saveRelationshipsUsing(fn ($record, ?bool $state) => $record->update(['sold_out_on' => $state ? today() : null])),
                                        TextInput::make('kitchen_points')
                                            ->label(__('Kitchen points'))
                                            ->helperText(__('How heavily this dish counts towards slot capacity.'))
                                            ->numeric()
                                            ->integer()
                                            ->minValue(1)
                                            ->default(1)
                                            ->visible(fn (): bool => app(ShopSettings::class)->capacityInPoints()),
                                    ]),
                                Section::make(__('Photo'))
                                    ->schema([
                                        FileUpload::make('image_path')
                                            ->hiddenLabel()
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('dishes')
                                            ->visibility('public'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
