<?php

namespace App\Filament\Resources\Reservations\Pages;

use App\Enums\ReservationStatus;
use App\Filament\Resources\Reservations\ReservationResource;
use App\Models\Reservation;
use App\Services\ShopSettings;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class ListReservations extends ListRecords
{
    protected static string $resource = ReservationResource::class;

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make(__('To confirm'))
                ->badge(Reservation::query()->where('status', ReservationStatus::Pending)->count() ?: null)
                ->badgeColor('danger')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', ReservationStatus::Pending)),
            'all' => Tab::make(__('All')),
        ];
    }

    /**
     * Opens on the requests that wait for an answer, when there are any.
     */
    public function getDefaultActiveTab(): string|int|null
    {
        return Reservation::query()->where('status', ReservationStatus::Pending)->exists() ? 'pending' : 'all';
    }

    protected function getHeaderActions(): array
    {
        $settings = app(ShopSettings::class);
        $closedToday = $settings->reservationsClosedOn(today());

        return [
            Action::make('toggleToday')
                ->label($closedToday ? __('Open reservations for today') : __('Close reservations for today'))
                ->icon($closedToday ? Heroicon::OutlinedLockOpen : Heroicon::OutlinedLockClosed)
                ->color($closedToday ? 'success' : 'danger')
                ->requiresConfirmation()
                ->modalDescription($closedToday ? __('Guests can reserve online for today again.') : __('Guests cannot reserve online for today any more. Reservations already made stay.'))
                ->action(function (ShopSettings $settings) use ($closedToday): void {
                    $closedToday ? $settings->reopenReservationsOn(today()) : $settings->closeReservationsOn(today());
                    Notification::make()->title($closedToday ? __('Reservations for today are open again') : __('Reservations for today are closed'))->success()->send();
                }),
            ActionGroup::make([
                Action::make('closeDay')
                    ->label(__('Close a day'))
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->schema([DatePicker::make('date')->label(__('Date'))->native(false)->displayFormat('j F Y')->minDate(today())->required()])
                    ->action(function (array $data, ShopSettings $settings): void {
                        $settings->closeReservationsOn(Carbon::parse($data['date']));
                        Notification::make()->title(__('Reservations closed on :date', ['date' => Carbon::parse($data['date'])->translatedFormat('l j F')]))->success()->send();
                    }),
                Action::make('reopenDay')
                    ->label(__('Open a closed day'))
                    ->icon(Heroicon::OutlinedLockOpen)
                    ->visible(fn (ShopSettings $settings): bool => $settings->closedReservationDates() !== [])
                    ->schema([
                        Select::make('date')->label(__('Date'))->required()
                            ->options(fn (ShopSettings $settings): array => collect($settings->closedReservationDates())->mapWithKeys(fn (string $date): array => [$date => Carbon::parse($date)->translatedFormat('l j F Y')])->all()),
                    ])
                    ->action(function (array $data, ShopSettings $settings): void {
                        $settings->reopenReservationsOn(Carbon::parse($data['date']));
                        Notification::make()->title(__('Reservations open again on :date', ['date' => Carbon::parse($data['date'])->translatedFormat('l j F')]))->success()->send();
                    }),
            ])->label(__('Closed days'))->icon(Heroicon::OutlinedCalendar)->button()->color('gray'),
            CreateAction::make(),
        ];
    }

    public function getSubheading(): ?string
    {
        $dates = app(ShopSettings::class)->closedReservationDates();

        return $dates === [] ? null : __('Closed for reservations: :dates', ['dates' => collect($dates)->map(fn (string $date): string => Carbon::parse($date)->translatedFormat('D j M'))->join(', ')]);
    }
}
