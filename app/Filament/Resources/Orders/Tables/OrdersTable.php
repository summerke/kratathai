<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        // New orders appear by themselves, without reloading the page.
        return $table
            ->poll('10s')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('number')
                    ->label(__('Number'))
                    ->searchable()
                    ->weight('medium'),
                TextColumn::make('slot_date')
                    ->label(__('Time'))
                    ->state(fn (Order $record): string => $record->slotLabel())
                    ->description(fn (Order $record): string => $record->fulfilment_type->getLabel())
                    ->sortable(query: fn (Builder $query, string $direction) => $query->orderBy('slot_date', $direction)->orderBy('slot_time', $direction)),
                TextColumn::make('customer_name')
                    ->label(__('Guest'))
                    ->searchable(['customer_name', 'customer_email', 'customer_phone'])
                    ->description(fn (Order $record): ?string => $record->isDelivery() ? $record->deliveryAddress() : $record->customer_phone),
                TextColumn::make('total')
                    ->label(__('Total'))
                    ->money('EUR', divideBy: 100)
                    ->sortable(),
                TextColumn::make('payment_status')
                    ->label(__('Payment'))
                    ->badge(),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge(),
                TextColumn::make('created_at')
                    ->label(__('Placed'))
                    ->dateTime('d-m-Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Filter::make('slot_date')
                    ->schema([DatePicker::make('date')->label(__('Date'))])
                    ->query(fn (Builder $query, array $data) => $query->when($data['date'] ?? null, fn (Builder $query, string $date) => $query->whereDate('slot_date', $date)))
                    ->indicateUsing(fn (array $data): ?string => ($data['date'] ?? null) ? __('Date: :date', ['date' => $data['date']]) : null),
                SelectFilter::make('status')->label(__('Status'))->options(OrderStatus::class),
                SelectFilter::make('payment_status')->label(__('Payment'))->options(PaymentStatus::class),
                SelectFilter::make('fulfilment_type')->label(__('Pickup or delivery'))->options(FulfilmentType::class),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }
}
