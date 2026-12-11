<?php

namespace App\Livewire;

use App\Exceptions\ShopException;
use App\Models\Reservation;
use App\Services\ReservationBooking;
use App\Services\ShopSettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * The guest's own reservation, reached through the link with its ulid; the guest can cancel it here.
 */
class ReservationDetails extends Component
{
    public Reservation $reservation;

    public function cancel(ReservationBooking $booking): void
    {
        try {
            $booking->cancelByGuest($this->reservation);
        } catch (ShopException $exception) {
            $this->addError('cancel', $exception->getMessage());

            return;
        }

        $this->reservation->refresh();
        $this->dispatch('notify', message: __('Your reservation is cancelled.'));
    }

    public function render(ShopSettings $settings): View
    {
        return view('livewire.reservation-details', [
            'settings' => $settings,
        ])->title(__('Your reservation'));
    }
}
