<?php

namespace App\Services;

use App\Enums\FulfilmentType;
use App\Exceptions\ShopException;
use App\Models\Order;
use App\Models\TimeSlot;
use Closure;
use Illuminate\Support\Facades\DB;

/**
 * Places an order in a slot without ever going over the slot's maximum, also when guests order at the same moment.
 *
 * The slot's time_slots row is locked first; every concurrent checkout for the same slot waits for that lock,
 * so each one counts the orders the previous one committed.
 */
class SlotReservation
{
    public function __construct(private readonly SlotPlanner $planner) {}

    /**
     * @param  Closure(TimeSlot): Order  $createOrder  Runs inside the transaction while the slot is locked.
     *
     * @throws ShopException When the slot is closed, too soon or has no room for this weight.
     */
    public function reserve(string $date, string $time, FulfilmentType $type, int $weight, Closure $createOrder): Order
    {
        // Outside the transaction: two guests creating the same row get one row, without a failed transaction.
        $row = TimeSlot::query()->createOrFirst(['date' => $date, 'time' => $time, 'type' => $type]);

        return DB::transaction(function () use ($row, $date, $time, $type, $weight, $createOrder): Order {
            // Must stay the first query of the transaction: on MySQL the snapshot for later reads starts
            // after this lock is granted, so the count below includes orders committed while we waited.
            $lockedRow = TimeSlot::query()->whereKey($row->id)->lockForUpdate()->firstOrFail();

            $slot = $this->planner->find($date, $time, $type);

            if ($slot === null || ! $slot->canTake($weight)) {
                throw new ShopException(__('This time slot is no longer available. Please choose another one.'));
            }

            return $createOrder($lockedRow);
        });
    }
}
