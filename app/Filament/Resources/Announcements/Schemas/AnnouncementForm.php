<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Enums\AnnouncementDisplay;
use App\Enums\AnnouncementType;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Message'))
                    ->description(fn (Get $get): string => self::isPopup($get)
                        ? __('Opens as a popup when a visitor arrives, for example to announce a holiday. Visitors see it once per visit.')
                        : __('Shown as a bar at the top of every page in the shop.'))
                    ->columns(2)
                    ->schema([
                        ToggleButtons::make('display')
                            ->label(__('Show as'))
                            ->options(AnnouncementDisplay::class)
                            ->default(AnnouncementDisplay::Banner)
                            ->inline()
                            ->live()
                            ->required()
                            ->columnSpanFull(),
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
                            ->rows(fn (Get $get): int => self::isPopup($get) ? 5 : 2)
                            ->maxLength(fn (Get $get): int => self::isPopup($get) ? 2000 : 500)
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label(__('Image'))
                            ->helperText(__('Optional. Shown above the text in the popup.'))
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('announcements')
                            ->visibility('public')
                            ->visible(fn (Get $get): bool => self::isPopup($get))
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
                            ->default(true)
                            ->hidden(fn (Get $get): bool => self::isPopup($get)),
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

    private static function isPopup(Get $get): bool
    {
        $display = $get('display');

        return ($display instanceof AnnouncementDisplay ? $display : AnnouncementDisplay::tryFrom((string) $display)) === AnnouncementDisplay::Popup;
    }
}
