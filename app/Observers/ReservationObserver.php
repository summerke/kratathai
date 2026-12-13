<?php

namespace App\Observers;

use App\Enums\ReservationStatus;
use App\Models\Reservation;
use App\Services\ActivityLogger;

/**
 * Logs every reservation and each change of its status, time or size, with who made it.
 */
class ReservationObserver
{
    public function __construct(private readonly ActivityLogger $log) {}

    public function created(Reservation $reservation): void
    {
        $this->log->record($reservation, 'placed', __('Reservation made: :guests persons on :moment (:status)', [
            'guests' => $reservation->party_size,
            'moment' => $reservation->label(),
            'status' => mb_strtolower($reservation->status->getLabel()),
        ]), $reservation->name);
    }

    public function updated(Reservation $reservation): void
    {
        $changes = [];

        if ($reservation->wasChanged('status')) {
            $from = $reservation->getOriginal('status');
            $changes[] = __('Status: :from → :to', ['from' => $from instanceof ReservationStatus ? $from->getLabel() : '—', 'to' => $reservation->status->getLabel()]);
        }

        if ($reservation->wasChanged('decline_reason') && filled($reservation->decline_reason)) {
            $changes[] = __('Reason: :reason', ['reason' => $reservation->decline_reason]);
        }

        if ($reservation->wasChanged(['date', 'time'])) {
            $changes[] = __('Moved to :moment', ['moment' => $reservation->label()]);
        }

        if ($reservation->wasChanged('party_size')) {
            $changes[] = __('Persons: :from → :to', ['from' => $reservation->getOriginal('party_size'), 'to' => $reservation->party_size]);
        }

        if ($changes !== []) {
            $this->log->record($reservation, $reservation->wasChanged('status') ? 'status' : 'changed', implode(' · ', $changes), $reservation->name);
        }
    }
}
