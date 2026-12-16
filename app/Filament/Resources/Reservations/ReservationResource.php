<?php

namespace App\Filament\Resources\Reservations;

use App\Enums\ReservationStatus;
use App\Filament\RelationManagers\ActivityLogsRelationManager;
use App\Filament\RelationManagers\MailLogsRelationManager;
use App\Filament\Resources\Reservations\Pages\CreateReservation;
use App\Filament\Resources\Reservations\Pages\EditReservation;
use App\Filament\Resources\Reservations\Pages\ListReservations;
use App\Filament\Resources\Reservations\Schemas\ReservationForm;
use App\Filament\Resources\Reservations\Tables\ReservationsTable;
use App\Models\Reservation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 3;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Orders');
    }

    public static function getModelLabel(): string
    {
        return __('reservation');
    }

    public static function getPluralModelLabel(): string
    {
        return __('reservations');
    }

    /**
     * Guests expected today, shown next to the menu item.
     */
    /**
     * Requests waiting for an answer come first; otherwise the guests expected today.
     */
    public static function getNavigationBadge(): ?string
    {
        $pending = Reservation::query()->where('status', ReservationStatus::Pending)->count();

        if ($pending > 0) {
            return (string) $pending;
        }

        $guests = (int) Reservation::query()
            ->whereDate('date', today())
            ->where('status', ReservationStatus::Confirmed)
            ->sum('party_size');

        return $guests > 0 ? (string) $guests : null;
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return Reservation::query()->where('status', ReservationStatus::Pending)->exists() ? __('Waiting for confirmation') : __('Guests expected today');
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return Reservation::query()->where('status', ReservationStatus::Pending)->exists() ? 'danger' : 'primary';
    }

    public static function form(Schema $schema): Schema
    {
        return ReservationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReservationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ActivityLogsRelationManager::class,
            MailLogsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListReservations::route('/'),
            'create' => CreateReservation::route('/create'),
            'edit' => EditReservation::route('/{record}/edit'),
        ];
    }
}
