<?php

namespace App\Filament\Resources\Reservations\Tables;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Services\ReservationBooking;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort(fn (Builder $query): Builder => $query->orderBy('date')->orderBy('time'))
            ->defaultGroup(Group::make('date')->label(__('Date'))->getTitleFromRecordUsing(fn (Reservation $record): string => $record->date->translatedFormat('l j F Y'))->collapsible())
            ->columns([
                TextColumn::make('time')->label(__('Time'))->weight('bold')->sortable(),
                TextColumn::make('party_size')->label(__('Persons'))->alignCenter()->sortable()
                    ->summarize(Sum::make()->label(__('Guests'))),
                TextColumn::make('name')->label(__('Name'))->searchable()
                    ->description(fn (Reservation $record): ?string => $record->notes ? str($record->notes)->limit(60)->toString() : null),
                TextColumn::make('phone')->label(__('Phone'))->searchable()
                    ->url(fn (Reservation $record): string => 'tel:'.preg_replace('/[^0-9+]/', '', $record->phone)),
                TextColumn::make('status')->label(__('Status'))->badge(),
                TextColumn::make('internal_notes')->label(__('Internal notes'))->limit(40)->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')->label(__('Booked at'))->dateTime('j M H:i')->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('upcoming')
                    ->label(__('From today'))
                    ->default()
                    ->query(fn (Builder $query): Builder => $query->whereDate('date', '>=', today())),
                SelectFilter::make('status')->label(__('Status'))->options(ReservationStatus::class),
            ])
            ->recordActions([
                ActionGroup::make([
                    Action::make('arrived')
                        ->label(__('Arrived'))
                        ->icon(Heroicon::OutlinedCheckCircle)
                        ->color('success')
                        ->visible(fn (Reservation $record): bool => $record->status === ReservationStatus::Confirmed)
                        ->action(fn (Reservation $record) => $record->update(['status' => ReservationStatus::Arrived])),
                    Action::make('noShow')
                        ->label(__('No-show'))
                        ->icon(Heroicon::OutlinedUserMinus)
                        ->color('warning')
                        ->visible(fn (Reservation $record): bool => $record->status === ReservationStatus::Confirmed)
                        ->action(fn (Reservation $record) => $record->update(['status' => ReservationStatus::NoShow])),
                    Action::make('cancel')
                        ->label(__('Cancel and inform the guest'))
                        ->icon(Heroicon::OutlinedXCircle)
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalDescription(__('The guest gets an email that the reservation is cancelled.'))
                        ->visible(fn (Reservation $record): bool => $record->status === ReservationStatus::Confirmed)
                        ->action(function (Reservation $record, ReservationBooking $booking): void {
                            $booking->cancelByRestaurant($record);
                            Notification::make()->title(__('Reservation cancelled'))->success()->send();
                        }),
                    EditAction::make(),
                ]),
            ]);
    }
}
