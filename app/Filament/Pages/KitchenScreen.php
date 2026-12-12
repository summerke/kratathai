<?php

namespace App\Filament\Pages;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\ShopException;
use App\Models\Order;
use App\Services\OrderFulfilment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use UnitEnum;

/**
 * Today's paid orders per slot, for a screen in the kitchen. Refreshes itself and plays a sound for new orders.
 */
class KitchenScreen extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'kitchen';

    protected string $view = 'filament.pages.kitchen-screen';

    /**
     * Highest order id the screen has announced, so each new order sounds once.
     */
    public int $lastAnnouncedOrderId = 0;

    public bool $showCompleted = false;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Orders');
    }

    public static function getNavigationLabel(): string
    {
        return __('Kitchen screen');
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Order::query()->where('status', OrderStatus::Paid)->whereDate('slot_date', today())->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'danger';
    }

    public function getTitle(): string
    {
        return __('Kitchen screen');
    }

    /**
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('openDisplay')
                ->label(__('Open as separate screen'))
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(KitchenDisplay::getUrl())
                ->openUrlInNewTab(),
        ];
    }

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    public function mount(): void
    {
        $this->lastAnnouncedOrderId = $this->latestPaidOrderId();
    }

    /**
     * Called by the poll: tells the browser to play the sound when orders came in since the last check.
     */
    public function checkForNewOrders(): void
    {
        $latest = $this->latestPaidOrderId();

        if ($latest > $this->lastAnnouncedOrderId) {
            $newCount = Order::query()->where('payment_status', PaymentStatus::Paid)->where('id', '>', $this->lastAnnouncedOrderId)->count();
            $this->lastAnnouncedOrderId = $latest;
            $this->dispatch('kitchen-new-order', count: $newCount);
        }
    }

    public function advance(int $orderId, OrderFulfilment $fulfilment): void
    {
        $order = Order::query()->findOrFail($orderId);

        try {
            $status = $fulfilment->advance($order);
        } catch (ShopException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();

            return;
        }

        Notification::make()->title(__('Order :number: :status', ['number' => $order->number, 'status' => $status->getLabel()]))->success()->send();
    }

    /**
     * Today's orders grouped per slot ("18:00 · Pickup"), earliest slot first.
     *
     * @return Collection<string, Collection<int, Order>>
     */
    public function slots(): Collection
    {
        $statuses = $this->showCompleted ? [...OrderStatus::open(), OrderStatus::Completed] : OrderStatus::open();

        return Order::query()
            ->with('items')
            ->whereDate('slot_date', today())
            ->whereIn('status', $statuses)
            ->where('payment_status', PaymentStatus::Paid)
            ->orderBy('slot_time')
            ->orderBy('fulfilment_type')
            ->orderBy('paid_at')
            ->get()
            ->groupBy(fn (Order $order): string => $order->slot_time.' · '.$order->fulfilment_type->getLabel());
    }

    public function upcomingCount(): int
    {
        return Order::query()->where('payment_status', PaymentStatus::Paid)->whereIn('status', OrderStatus::open())->whereDate('slot_date', '>', today())->count();
    }

    private function latestPaidOrderId(): int
    {
        return (int) Order::query()->where('payment_status', PaymentStatus::Paid)->max('id');
    }
}
