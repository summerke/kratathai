<?php

namespace App\Services;

use App\Enums\FulfilmentType;
use App\Exceptions\ShopException;
use App\Models\TimeSlot;
use App\Support\Slot;
use Carbon\CarbonImmutable;

/**
 * The owner's changes to single slots (busy evening, staff shortage): a lower or higher maximum, or closed.
 * Shared by the admin and the MCP tools.
 */
class SlotOverrides
{
    public function __construct(private readonly SlotPlanner $planner) {}

    /**
     * @param  int|null  $capacity  Null returns to the default maximum from the settings.
     *
     * @throws ShopException When there is no such slot on that date.
     */
    public function update(string $date, string $time, FulfilmentType $type, ?int $capacity, bool $isClosed): Slot
    {
        if (! in_array($time, $this->planner->timesOn(CarbonImmutable::parse($date), $type), true)) {
            throw new ShopException(__('There is no :type slot at :time on :date.', ['type' => mb_strtolower($type->getLabel()), 'time' => $time, 'date' => $date]));
        }

        TimeSlot::query()->updateOrCreate(
            ['date' => $date, 'time' => $time, 'type' => $type],
            ['capacity_override' => $capacity === null ? null : max(0, $capacity), 'is_closed' => $isClosed],
        );

        return $this->planner->find($date, $time, $type);
    }
}
