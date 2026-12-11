<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Enums\AnnouncementType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Message'))
                    ->description(__('Shown as a bar at the top of every page in the shop.'))
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label(__('Title'))
                            ->required()
                            ->maxLength(120),
                        Select::make('type')
                            ->label(__('Type'))
                            ->options(AnnouncementType::class)
                            ->default(AnnouncementType::Info)
                            ->required(),
                        Textarea::make('body')
                            ->label(__('Text'))
                            ->rows(2)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        TextInput::make('link_url')
                            ->label(__('Link'))
                            ->url(),
                        TextInput::make('link_label')
                            ->label(__('Link text'))
                            ->maxLength(40),
                    ]),
                Section::make(__('Visibility'))
                    ->columns(2)
                    ->schema([
                        Toggle::make('is_active')
                            ->label(__('Active'))
                            ->default(true),
                        Toggle::make('is_dismissible')
                            ->label(__('Visitors can close it'))
                            ->default(true),
                        DateTimePicker::make('starts_at')
                            ->label(__('Show from'))
                            ->seconds(false),
                        DateTimePicker::make('ends_at')
                            ->label(__('Show until'))
                            ->seconds(false)
                            ->after('starts_at'),
                    ]),
            ]);
    }
}
