<?php

namespace App\Filament\Widgets;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\ReservationStatus;
use App\Filament\Resources\Reservations\ReservationResource;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Reservation;
use App\Services\ShopSettings;
use App\Support\Money;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class RestaurantStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $settings = app(ShopSettings::class);
        $paid = Order::query()->where('payment_status', PaymentStatus::Paid);
        $paidToday = (clone $paid)->whereDate('paid_at', today());

        $stats = [
            Stat::make(__('Revenue today'), Money::format((int) (clone $paidToday)->sum('total')))
                ->description(trans_choice(':count order|:count orders', (clone $paidToday)->count())),
            Stat::make(__('Revenue this month'), Money::format((int) (clone $paid)->where('paid_at', '>=', now()->startOfMonth())->sum('total'))),
            Stat::make(__('New in the kitchen'), (string) Order::query()->where('status', OrderStatus::Paid)->count())
                ->color('danger'),
            Stat::make(__('Sold out today'), (string) Dish::query()->whereDate('sold_out_on', today())->count())
                ->color('warning'),
        ];

        $pendingReservations = Reservation::query()->where('status', ReservationStatus::Pending)->count();

        if ($pendingReservations > 0) {
            // First, so it is the first thing you see when you open the admin app.
            array_unshift($stats, Stat::make(__('Reservations to confirm'), (string) $pendingReservations)
                ->description(__('Tap to confirm or decline'))
                ->color('danger')
                ->url(ReservationResource::getUrl('index', ['tab' => 'pending'])));
        }

        if ($settings->holidayModeActive()) {
            $stats[] = Stat::make(__('Holiday mode'), __('On'))
                ->description($settings->acceptsOrders() ? __('Orders for later are accepted') : __('Ordering is paused'))
                ->color('warning');
        }

        return $stats;
    }
}
