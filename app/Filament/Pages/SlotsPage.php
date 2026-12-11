<?php

namespace App\Filament\Pages;

use App\Enums\FulfilmentType;
use App\Exceptions\ShopException;
use App\Services\SlotOverrides;
use App\Services\SlotPlanner;
use App\Support\Slot;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * Occupancy of the slots on a day, where the owner lowers a maximum or closes a slot.
 */
class SlotsPage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClock;

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'slots';

    protected string $view = 'filament.pages.slots';

    public string $date = '';

    public string $type = 'pickup';

    /**
     * Capacity typed per slot time, before saving.
     *
     * @var array<string, int|string|null>
     */
    public array $capacities = [];

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Orders');
    }

    public static function getNavigationLabel(): string
    {
        return __('Time slots');
    }

    public function getTitle(): string
    {
        return __('Time slots');
    }

    public function mount(): void
    {
        $this->date = today()->toDateString();
    }

    public function shiftDate(int $days): void
    {
        $this->date = CarbonImmutable::parse($this->date)->addDays($days)->toDateString();
        $this->capacities = [];
    }

    public function updatedDate(): void
    {
        $this->capacities = [];
    }

    public function updatedType(): void
    {
        $this->capacities = [];
    }

    public function saveCapacity(string $time, SlotOverrides $overrides, SlotPlanner $planner): void
    {
        $slot = $planner->find($this->date, $time, $this->fulfilmentType());
        $capacity = $this->capacities[$time] ?? null;

        $this->change(fn () => $overrides->update($this->date, $time, $this->fulfilmentType(), $capacity === '' || $capacity === null ? null : (int) $capacity, (bool) $slot?->isClosed));
    }

    public function toggleClosed(string $time, SlotOverrides $overrides, SlotPlanner $planner): void
    {
        $slot = $planner->find($this->date, $time, $this->fulfilmentType());

        $this->change(fn () => $overrides->update($this->date, $time, $this->fulfilmentType(), $slot?->hasOverride ? $slot->capacity : null, ! $slot?->isClosed));
    }

    public function resetSlot(string $time, SlotOverrides $overrides): void
    {
        unset($this->capacities[$time]);
        $this->change(fn () => $overrides->update($this->date, $time, $this->fulfilmentType(), null, false));
    }

    /**
     * @return list<Slot>
     */
    public function slots(): array
    {
        if ($this->date === '') {
            return [];
        }

        return app(SlotPlanner::class)->slotsOn(CarbonImmutable::parse($this->date), $this->fulfilmentType());
    }

    private function fulfilmentType(): FulfilmentType
    {
        return FulfilmentType::tryFrom($this->type) ?? FulfilmentType::Pickup;
    }

    private function change(callable $update): void
    {
        try {
            $slot = $update();
        } catch (ShopException $exception) {
            Notification::make()->title($exception->getMessage())->danger()->send();

            return;
        }

        unset($this->capacities[$slot->time()]);
        Notification::make()->title(__('Slot :time saved', ['time' => $slot->time()]))->success()->send();
    }
}
