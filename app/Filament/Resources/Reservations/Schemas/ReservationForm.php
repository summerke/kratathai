<?php

namespace App\Filament\Resources\Reservations\Schemas;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

/**
 * For reservations the restaurant takes by phone, and to change one. The maximum per time slot does not apply here:
 * the restaurant decides.
 */
class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('When'))
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        DatePicker::make('date')->label(__('Date'))->native(false)->displayFormat('l j F Y')->required(),
                        TimePicker::make('time')->label(__('Time'))->seconds(false)->format('H:i')->required(),
                        TextInput::make('party_size')->label(__('Persons'))->numeric()->integer()->minValue(1)->maxValue(200)->default(2)->required(),
                        // "Awaiting confirmation" belongs to a guest's request only; it can not be chosen by hand.
                        Select::make('status')->label(__('Status'))
                            ->options(fn (?Reservation $record): array => collect(ReservationStatus::cases())
                                ->reject(fn (ReservationStatus $status): bool => $status === ReservationStatus::Pending && $record?->status !== ReservationStatus::Pending)
                                ->mapWithKeys(fn (ReservationStatus $status): array => [$status->value => $status->getLabel()])
                                ->all())
                            ->default(ReservationStatus::Confirmed->value)
                            ->required(),
                    ]),
                Section::make(__('Guest'))
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')->label(__('Name'))->required()->maxLength(255),
                        TextInput::make('phone')->label(__('Phone'))->tel()->required()->maxLength(30),
                        TextInput::make('email')->label(__('Email'))->email()->required()->maxLength(255),
                        Textarea::make('notes')->label(__('Notes from the guest'))->rows(2)->columnSpanFull(),
                        Textarea::make('internal_notes')->label(__('Internal notes'))->helperText(__('Only visible in the admin, e.g. the table number.'))->rows(2)->columnSpanFull(),
                    ]),
            ]);
    }
}
