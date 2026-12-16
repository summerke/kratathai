<?php

namespace App\Filament\Resources\MailLogs\Tables;

use App\Enums\MailStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Filament\Resources\Reservations\ReservationResource;
use App\Models\MailLog;
use App\Models\Order;
use App\Models\Reservation;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MailLogsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('10s')
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('related'))
            ->defaultSort('id', 'desc')
            ->columns([
                ...self::columns(),
                TextColumn::make('related')->label(__('About'))
                    ->state(fn (MailLog $record): ?string => match (true) {
                        $record->related instanceof Order => $record->related->number,
                        $record->related instanceof Reservation => $record->related->name,
                        default => null,
                    })
                    ->url(fn (MailLog $record): ?string => match (true) {
                        $record->related instanceof Order => OrderResource::getUrl('view', ['record' => $record->related]),
                        $record->related instanceof Reservation => ReservationResource::getUrl('edit', ['record' => $record->related]),
                        default => null,
                    })
                    ->color('primary'),
            ])
            ->filters([
                SelectFilter::make('status')->label(__('Status'))->options(MailStatus::class),
                SelectFilter::make('type')->label(__('Type'))->options(MailLog::types()),
            ]);
    }

    /**
     * Shared with the mail list on an order or reservation.
     *
     * @return list<TextColumn>
     */
    public static function columns(): array
    {
        return [
            TextColumn::make('created_at')->label(__('When'))->dateTime('j M Y H:i')->sortable(),
            TextColumn::make('status')->label(__('Status'))->badge(),
            TextColumn::make('type')->label(__('Email'))
                ->formatStateUsing(fn (MailLog $record): string => $record->typeLabel())
                ->description(fn (MailLog $record): ?string => $record->subject)
                ->searchable(['subject'])
                ->wrap(),
            TextColumn::make('recipient')->label(__('To'))->searchable()->wrap(),
            TextColumn::make('error')->label(__('Error'))->color('danger')->limit(80)
                ->tooltip(fn (MailLog $record): ?string => $record->error)
                ->wrap(),
        ];
    }
}
