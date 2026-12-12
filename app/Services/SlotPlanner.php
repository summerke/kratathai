<?php

namespace App\Services;

use App\Enums\FulfilmentType;
use App\Models\OpeningException;
use App\Models\Order;
use App\Models\TimeSlot;
use App\Support\Slot;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

/**
 * Calculates pickup slots and delivery moments from the kitchen hours, exception days and slot settings.
 *
 * - Pickup slots start at opening time (17:00, 17:15, ...); delivery moments one delivery duration later
 *   (17:30, 18:00, ...), because the first ride needs food that is already cooked.
 * - No slot starts within the "last slot before closing" margin.
 * - A slot that starts sooner than the order lead time (separate for pickup and delivery) cannot be chosen.
 * - After the same-day order deadline (e.g. 17:00) no slot of that day can be chosen any more.
 */
class SlotPlanner
{
    public function __construct(private readonly ShopSettings $settings) {}

    /**
     * Kitchen hours on a date, after exception days and holiday mode.
     *
     * @return array{opens: string, closes: string}|null Null when closed.
     */
    public function hoursOn(CarbonInterface $date): ?array
    {
        if ($this->settings->isHolidayOn($date)) {
            return null;
        }

        $exception = OpeningException::query()->whereDate('date', $date->toDateString())->first();

        if ($exception !== null) {
            if ($exception->is_closed || blank($exception->opens) || blank($exception->closes)) {
                return null;
            }

            return ['opens' => $exception->opens, 'closes' => $exception->closes];
        }

        return $this->settings->kitchenHours()->hoursOn($date->isoWeekday());
    }

    /**
     * Start times ("H:i") of the slots on a date, whether or not they are still available.
     *
     * @return list<string>
     */
    public function timesOn(CarbonInterface $date, FulfilmentType $type): array
    {
        $hours = $this->hoursOn($date);

        if ($hours === null) {
            return [];
        }

        $day = CarbonImmutable::parse($date->toDateString());
        $step = $this->settings->slotMinutes($type);
        $closes = $day->setTimeFromTimeString($hours['closes']);
        $lastStart = $closes->subMinutes($this->settings->lastSlotBeforeClosingMinutes($type));
        $start = $day->setTimeFromTimeString($hours['opens']);

        if ($type === FulfilmentType::Delivery) {
            $start = $start->addMinutes($step);
        }

        $times = [];

        for ($moment = $start; $moment->lte($lastStart); $moment = $moment->addMinutes($step)) {
            $times[] = $moment->format('H:i');
        }

        return $times;
    }

    /**
     * All slots on a date with their occupancy, including full, closed and too-soon ones.
     *
     * @return list<Slot>
     */
    public function slotsOn(CarbonInterface $date, FulfilmentType $type): array
    {
        $times = $this->timesOn($date, $type);

        if ($times === []) {
            return [];
        }

        $dateString = $date->toDateString();
        $overrides = TimeSlot::query()->whereDate('date', $dateString)->where('type', $type)->get()->keyBy('time');
        $booked = $this->bookedWeights($dateString, $type);
        $earliest = CarbonImmutable::now()->addMinutes($this->settings->orderLeadMinutes($type));
        $capacity = $this->settings->slotCapacity($type, $date);
        $isPastDeadline = $this->isPastSameDayOrderDeadline($date, $type);

        return array_map(function (string $time) use ($dateString, $type, $overrides, $booked, $earliest, $capacity, $isPastDeadline): Slot {
            $startsAt = CarbonImmutable::parse("{$dateString} {$time}");
            /** @var TimeSlot|null $override */
            $override = $overrides->get($time);

            return new Slot(
                startsAt: $startsAt,
                type: $type,
                capacity: $override?->capacity_override ?? $capacity,
                booked: (int) ($booked[$time] ?? 0),
                isClosed: (bool) $override?->is_closed,
                isTooSoon: $isPastDeadline || $startsAt->lt($earliest),
                hasOverride: $override !== null && ($override->is_closed || $override->capacity_override !== null),
            );
        }, $times);
    }

    /**
     * Whether ordering for this date has closed: the deadline includes its own minute, so 17:00 still counts.
     */
    public function isPastSameDayOrderDeadline(CarbonInterface $date, FulfilmentType $type): bool
    {
        $deadline = $this->settings->sameDayOrderDeadline($type);

        if ($deadline === null) {
            return false;
        }

        $closesAt = CarbonImmutable::parse($date->toDateString())->setTimeFromTimeString($deadline)->addMinute();

        return CarbonImmutable::now()->gte($closesAt);
    }

    public function find(string $date, string $time, FulfilmentType $type): ?Slot
    {
        foreach ($this->slotsOn(CarbonImmutable::parse($date), $type) as $slot) {
            if ($slot->time() === $time) {
                return $slot;
            }
        }

        return null;
    }

    /**
     * Dates a guest can order for (today plus the days ahead), each with the slots that fit an order of this weight.
     *
     * @return list<array{date: CarbonImmutable, slots: list<Slot>}>
     */
    public function selectableDays(FulfilmentType $type, int $weight = 1): array
    {
        if (! $this->settings->fulfilmentEnabled($type)) {
            return [];
        }

        $days = [];

        foreach (range(0, $this->settings->orderDaysAhead()) as $offset) {
            $date = CarbonImmutable::today()->addDays($offset);
            $slots = array_values(array_filter($this->slotsOn($date, $type), fn (Slot $slot): bool => $slot->canTake($weight)));

            if ($slots !== []) {
                $days[] = ['date' => $date, 'slots' => $slots];
            }
        }

        return $days;
    }

    /**
     * Weight of the orders holding a place, per slot time.
     *
     * @return array<string, int>
     */
    public function bookedWeights(string $date, FulfilmentType $type): array
    {
        return Order::query()
            ->holdingCapacity()
            ->whereDate('slot_date', $date)
            ->where('fulfilment_type', $type)
            ->groupBy('slot_time')
            ->selectRaw('slot_time, SUM(capacity_weight) as weight')
            ->pluck('weight', 'slot_time')
            ->map(fn (mixed $weight): int => (int) $weight)
            ->all();
    }
}
