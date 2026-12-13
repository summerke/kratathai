<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrders extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        // New orders appear by themselves on the dashboard.
        return $table
            ->poll('10s')
            ->heading(__('Today\'s orders'))
            ->query(Order::query()
                ->confirmed()
                ->whereIn('status', OrderStatus::open())
                ->whereDate('slot_date', today())
                ->orderBy('slot_time'))
            ->paginated([10])
            ->emptyStateHeading(__('No open orders for today'))
            ->emptyStateIcon('heroicon-o-check-badge')
            ->columns([
                TextColumn::make('slot_time')->label(__('Time'))->weight('bold'),
                TextColumn::make('fulfilment_type')->label(__('Pickup or delivery')),
                TextColumn::make('number')->label(__('Number')),
                TextColumn::make('customer_name')->label(__('Guest')),
                TextColumn::make('total')->label(__('Total'))->money('EUR', divideBy: 100),
                TextColumn::make('status')->label(__('Status'))->badge(),
            ])
            ->recordActions([
                Action::make('open')
                    ->label(__('Open'))
                    ->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
