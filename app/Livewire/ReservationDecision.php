<?php

namespace App\Livewire;

use App\Enums\ReservationStatus;
use App\Exceptions\ShopException;
use App\Models\Reservation;
use App\Services\ActivityLogger;
use App\Services\ReservationBooking;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Where the button in the restaurant's mail leads: confirm a reservation request, or decline it with a reason.
 * Only reachable through the signed link in that mail, so whoever has the mail can decide without logging in.
 */
class ReservationDecision extends Component
{
    public Reservation $reservation;

    public string $declineReason = '';

    public function confirm(ReservationBooking $booking): void
    {
        $this->decide(fn () => $booking->confirm($this->reservation), __('Reservation confirmed. The guest gets an email.'));
    }

    public function decline(ReservationBooking $booking): void
    {
        $this->validate(['declineReason' => ['nullable', 'string', 'max:500']]);

        $this->decide(fn () => $booking->decline($this->reservation, $this->declineReason), __('Reservation declined. The guest gets an email.'));
    }

    private function decide(callable $change, string $message): void
    {
        try {
            app(ActivityLogger::class)->actingAs('email', null, $change);
        } catch (ShopException $exception) {
            $this->addError('decision', $exception->getMessage());

            return;
        }

        $this->reservation->refresh();
        $this->dispatch('notify', message: $message);
    }

    public function render(): View
    {
        return view('livewire.reservation-decision', [
            'isPending' => $this->reservation->status === ReservationStatus::Pending,
        ])->title(__('Reservation request'));
    }
}
