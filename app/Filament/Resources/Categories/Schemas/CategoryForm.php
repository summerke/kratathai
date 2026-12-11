<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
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
                            ->label(__('Name'))
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                        TextInput::make('slug')
                            ->label(__('Anchor in the menu'))
                            ->required()
                            ->alphaDash()
                            ->unique(ignoreRecord: true),
                        Textarea::make('description')
                            ->label(__('Description'))
                            ->rows(2)
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label(__('Visible on the menu'))
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
                Section::make(__('Daypart'))
                    ->description(__('Optional: only orderable for times in this window, e.g. lunch 11:00 – 15:00. Leave empty for all day.'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TimePicker::make('available_from')->label(__('From'))->seconds(false)->format('H:i')->requiredWith('available_until'),
                        TimePicker::make('available_until')->label(__('Until'))->seconds(false)->format('H:i')->requiredWith('available_from')->after('available_from'),
                    ]),
            ]);
    }
}
