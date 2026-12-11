<?php

namespace App\Filament\Resources\OpeningExceptions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class OpeningExceptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->description(__('A date with other hours than usual. Slots on this date follow these hours.'))
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        DatePicker::make('date')->label(__('Date'))->required()->unique(ignoreRecord: true)->native(false)->displayFormat('l j F Y'),
                        Toggle::make('is_closed')->label(__('Closed all day'))->default(true)->live()->inline(false),
                        TimePicker::make('opens')->label(__('From'))->seconds(false)->format('H:i')->visible(fn (Get $get): bool => ! $get('is_closed'))->required(fn (Get $get): bool => ! $get('is_closed')),
                        TimePicker::make('closes')->label(__('Until'))->seconds(false)->format('H:i')->visible(fn (Get $get): bool => ! $get('is_closed'))->required(fn (Get $get): bool => ! $get('is_closed'))->after('opens'),
                        TextInput::make('note')->label(__('Note'))->placeholder(__('e.g. Christmas, private party'))->columnSpanFull(),
                    ]),
            ]);
    }
}
