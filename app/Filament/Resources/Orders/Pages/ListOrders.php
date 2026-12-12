<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListOrders extends ListRecords
{
    protected static string $resource = OrderResource::class;

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        return [
            'today' => Tab::make(__('Today'))
                ->badge(Order::query()->whereIn('status', OrderStatus::open())->whereDate('slot_date', today())->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', OrderStatus::open())->whereDate('slot_date', today())),
            'open' => Tab::make(__('To do'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('status', OrderStatus::open())),
            'paid' => Tab::make(__('All paid'))
                ->modifyQueryUsing(fn (Builder $query) => $query->whereIn('payment_status', [...PaymentStatus::confirmed(), PaymentStatus::Refunded])),
            'all' => Tab::make(__('All')),
        ];
    }
}
