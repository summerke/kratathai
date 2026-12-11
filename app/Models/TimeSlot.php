<?php

namespace App\Models;

use App\Enums\FulfilmentType;
use Database\Factories\TimeSlotFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Stored state of one calculated slot: the owner's override and the row checkout locks.
 * See App\Services\SlotPlanner for how slots are calculated.
 */
#[Fillable(['date', 'time', 'type', 'capacity_override', 'is_closed'])]
class TimeSlot extends Model
{
    /** @use HasFactory<TimeSlotFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'type' => FulfilmentType::class,
            'capacity_override' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
