<?php

namespace App\Models;

use App\Enums\ReservationStatus;
use App\Observers\ReservationObserver;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

#[ObservedBy(ReservationObserver::class)]
#[Fillable(['status', 'date', 'time', 'party_size', 'name', 'email', 'phone', 'notes', 'internal_notes', 'cancelled_at', 'confirmed_at', 'decline_reason'])]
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
            'confirmed_at' => 'datetime',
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
        $query->whereNotIn('status', [ReservationStatus::Cancelled, ReservationStatus::Declined]);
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
        return in_array($this->status, [ReservationStatus::Pending, ReservationStatus::Confirmed], true) && $this->startsAt()->isFuture();
    }

    /**
     * The link in the restaurant's mail to confirm or decline; it works until the reservation starts.
     */
    public function decisionUrl(): string
    {
        return URL::temporarySignedRoute('reservations.decide', $this->startsAt(), $this);
    }

    /**
     * @return MorphMany<ActivityLog, $this>
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject')->latest('id');
    }

    /**
     * The emails sent about this reservation.
     *
     * @return MorphMany<MailLog, $this>
     */
    public function mailLogs(): MorphMany
    {
        return $this->morphMany(MailLog::class, 'related')->latest('id');
    }
}
