<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

#[Fillable(['status', 'date', 'time', 'party_size', 'name', 'email', 'phone', 'notes', 'internal_notes', 'cancelled_at'])]
class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory, HasUlids;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ReservationStatus::class,
            'date' => 'date',
            'party_size' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * The ulid column holds the public id; the numeric id stays the primary key.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['ulid'];
    }

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }

    /**
     * @param  Builder<Reservation>  $query
     */
    public function scopeTakingSeats(Builder $query): void
    {
        $query->where('status', '!=', ReservationStatus::Cancelled);
    }

    public function startsAt(): Carbon
    {
        return Carbon::parse($this->date->toDateString().' '.$this->time);
    }

    public function label(): string
    {
        return $this->date->translatedFormat('l j F').' '.__('at').' '.$this->time;
    }

    /**
     * Guests can cancel online until the reservation starts.
     */
    public function canBeCancelledByGuest(): bool
    {
        return $this->status === ReservationStatus::Confirmed && $this->startsAt()->isFuture();
    }
}
