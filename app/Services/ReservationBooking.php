<?php

namespace App\Services;

use App\Enums\ReservationStatus;
use App\Exceptions\ShopException;
use App\Mail\NewReservationReceived;
use App\Mail\ReservationCancelled;
use App\Mail\ReservationConfirmation;
use App\Mail\ReservationDeclined;
use App\Mail\ReservationRequested;
use App\Models\Reservation;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;

/**
 * Books and cancels table reservations, and sends the mails that go with them.
 */
class ReservationBooking
{
    public function __construct(
        private readonly ReservationPlanner $planner,
        private readonly ShopSettings $settings,
    ) {}

    /**
     * @param  array{date: string, time: string, party_size: int, name: string, email: string, phone: string, notes?: string|null}  $details
     *
     * @throws ShopException When reservations are off or the time is full or no longer offered.
     */
    public function book(array $details): Reservation
    {
        if (! $this->settings->reservationsEnabled()) {
            throw new ShopException(__('Reserving online is not possible right now. Please call us.'));
        }

        // One booking per date at a time, so two guests can never both take the last seats of a slot.
        $lock = Cache::lock('reservations:'.$details['date'], 10);

        try {
            $reservation = $lock->block(5, function () use ($details): Reservation {
                if (! $this->planner->isAvailable(Carbon::parse($details['date']), $details['time'], (int) $details['party_size'])) {
                    throw new ShopException(__('This time is no longer available. Please choose another one.'));
                }

                return Reservation::create([
                    ...$details,
                    'status' => $this->settings->reservationsNeedConfirmation() ? ReservationStatus::Pending : ReservationStatus::Confirmed,
                    'confirmed_at' => $this->settings->reservationsNeedConfirmation() ? null : now(),
                ]);
            });
        } catch (LockTimeoutException $exception) {
            throw new ShopException(__('It is very busy right now. Please try again.'), previous: $exception);
        }

        Mail::to($reservation->email)->queue($reservation->status === ReservationStatus::Pending ? new ReservationRequested($reservation) : new ReservationConfirmation($reservation));

        if ($notify = $this->settings->orderNotificationEmail()) {
            Mail::to($notify)->queue(new NewReservationReceived($reservation));
        }

        return $reservation;
    }

    /**
     * The restaurant accepts a reservation request; the guest gets the confirmation mail.
     *
     * @throws ShopException
     */
    public function confirm(Reservation $reservation): void
    {
        if ($reservation->status !== ReservationStatus::Pending) {
            throw new ShopException(__('This reservation has already been handled.'));
        }

        $reservation->update(['status' => ReservationStatus::Confirmed, 'confirmed_at' => now()]);

        Mail::to($reservation->email)->queue(new ReservationConfirmation($reservation));
    }

    /**
     * The restaurant turns a reservation request down; the guest gets a mail with the reason, when given.
     *
     * @throws ShopException
     */
    public function decline(Reservation $reservation, ?string $reason = null): void
    {
        if ($reservation->status !== ReservationStatus::Pending) {
            throw new ShopException(__('This reservation has already been handled.'));
        }

        $reservation->update([
            'status' => ReservationStatus::Declined,
            'decline_reason' => filled($reason) ? trim($reason) : null,
            'cancelled_at' => now(),
        ]);

        Mail::to($reservation->email)->queue(new ReservationDeclined($reservation));
    }

    public function cancelByGuest(Reservation $reservation): void
    {
        if (! $reservation->canBeCancelledByGuest()) {
            throw new ShopException(__('This reservation can no longer be cancelled online. Please call us.'));
        }

        $reservation->update(['status' => ReservationStatus::Cancelled, 'cancelled_at' => now()]);

        if ($notify = $this->settings->orderNotificationEmail()) {
            Mail::to($notify)->queue(new ReservationCancelled($reservation, byGuest: true));
        }
    }

    /**
     * The restaurant cancels, e.g. for a private party; the guest gets a mail.
     */
    public function cancelByRestaurant(Reservation $reservation): void
    {
        $reservation->update(['status' => ReservationStatus::Cancelled, 'cancelled_at' => now()]);

        Mail::to($reservation->email)->queue(new ReservationCancelled($reservation, byGuest: false));
    }
}
