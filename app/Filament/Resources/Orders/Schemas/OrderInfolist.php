<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use App\Models\OrderItem;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Grid::make(3)
                    ->columnSpanFull()
                    ->schema([
                        Group::make()
                            ->columnSpan(2)
                            ->schema([
                                Section::make(__('Dishes'))
                                    ->schema([
                                        RepeatableEntry::make('items')
                                            ->hiddenLabel()
                                            ->table([
                                                RepeatableEntry\TableColumn::make(__('Dish')),
                                                RepeatableEntry\TableColumn::make(__('Qty'))->alignCenter(),
                                                RepeatableEntry\TableColumn::make(__('Price'))->alignEnd(),
                                                RepeatableEntry\TableColumn::make(__('Total'))->alignEnd(),
                                            ])
                                            ->schema([
                                                TextEntry::make('name')
                                                    ->weight('medium')
                                                    ->belowContent(fn (OrderItem $record): ?string => collect([$record->promotion_name, $record->optionsLabel(), $record->note ? "“{$record->note}”" : null])->filter()->implode(' · ') ?: null),
                                                TextEntry::make('quantity')->alignCenter(),
                                                TextEntry::make('unit_price')->money('EUR', divideBy: 100)->alignEnd(),
                                                TextEntry::make('total')->money('EUR', divideBy: 100)->alignEnd(),
                                            ]),
                                        Grid::make(5)->schema([
                                            TextEntry::make('subtotal')->label(__('Subtotal'))->money('EUR', divideBy: 100),
                                            TextEntry::make('delivery_cost')->label(__('Delivery cost'))->money('EUR', divideBy: 100),
                                            TextEntry::make('tip')->label(__('Tip'))->money('EUR', divideBy: 100),
                                            TextEntry::make('vat_total')->label(__('Incl. VAT'))->money('EUR', divideBy: 100),
                                            TextEntry::make('total')->label(__('Total'))->money('EUR', divideBy: 100)->weight('bold'),
                                        ]),
                                    ]),
                                Section::make(__('Notes'))
                                    ->schema([
                                        TextEntry::make('notes')->label(__('From the guest'))->placeholder('—'),
                                        TextEntry::make('internal_notes')->label(__('Internal'))->placeholder('—'),
                                        TextEntry::make('cancellation_reason')->label(__('Reason for cancelling'))->visible(fn (?string $state): bool => filled($state)),
                                    ]),
                            ]),
                        Group::make()
                            ->columnSpan(1)
                            ->schema([
                                Section::make(__('Status'))
                                    ->schema([
                                        TextEntry::make('slot')
                                            ->label(fn (Order $record): string => $record->fulfilment_type->getLabel())
                                            ->state(fn (Order $record): string => $record->slotLabel())
                                            ->weight('bold'),
                                        TextEntry::make('status')->label(__('Order'))->badge(),
                                        TextEntry::make('payment_status')->label(__('Payment'))->badge(),
                                        TextEntry::make('payment_method')->label(__('Payment method'))->formatStateUsing(fn ($state, $record): string => $record->paymentMethodLabel()),
                                        TextEntry::make('created_at')->label(__('Placed'))->dateTime('d-m-Y H:i'),
                                        TextEntry::make('paid_at')->label(__('Paid'))->dateTime('d-m-Y H:i')->placeholder('—'),
                                        TextEntry::make('mollie_payment_id')->label(__('Mollie ID'))->placeholder('—')->copyable()->hidden(fn (Order $record): bool => $record->paynl_order_id !== null),
                                        TextEntry::make('paynl_order_id')->label(__('Pay.nl ID'))->copyable()->visible(fn (Order $record): bool => $record->paynl_order_id !== null),
                                    ]),
                                Section::make(__('Guest'))
                                    ->schema([
                                        TextEntry::make('customer_name')->label(__('Name')),
                                        TextEntry::make('user.email')->label(__('Account'))->placeholder(__('Ordered as guest')),
                                        TextEntry::make('customer_phone')->label(__('Phone'))->placeholder('—')->url(fn (Order $record): ?string => $record->customer_phone ? 'tel:'.preg_replace('/[^0-9+]/', '', $record->customer_phone) : null),
                                        TextEntry::make('customer_email')->label(__('Email'))->copyable()->url(fn (Order $record): string => 'mailto:'.$record->customer_email),
                                        TextEntry::make('address')
                                            ->label(__('Delivery address'))
                                            ->state(fn (Order $record): string => $record->deliveryAddress())
                                            ->visible(fn (Order $record): bool => $record->isDelivery()),
                                        TextEntry::make('deliveryZone.name')->label(__('Delivery zone'))->visible(fn (Order $record): bool => $record->isDelivery()),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
