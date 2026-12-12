<?php

namespace App\Livewire;

use App\Exceptions\ShopException;
use App\Services\ReservationBooking;
use App\Services\ReservationPlanner;
use App\Services\ShopSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Reserve a table: group size, date and arrival time first, then the guest's details.
 */
class ReservationPage extends Component
{
    /**
     * Reservations one IP address can make per hour. A reservation needs no payment, so without a limit a script
     * could take every seat of every evening and send confirmation mails to any address.
     */
    private const int RESERVATIONS_PER_IP = 3;

    public int $partySize = 2;

    public ?string $date = null;

    public ?string $time = null;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public string $notes = '';

    public function mount(): void
    {
        $this->date = $this->dates[0] ?? null;
    }

    public function updatedPartySize(): void
    {
        $this->partySize = max(1, min($this->partySize, app(ShopSettings::class)->reservationMaxPartySize()));
        unset($this->dates, $this->times);

        if (! in_array($this->date, $this->dates, true)) {
            $this->date = $this->dates[0] ?? null;
        }

        $this->keepTimeOnlyWhenAvailable();
    }

    public function updatedDate(): void
    {
        unset($this->times);
        $this->keepTimeOnlyWhenAvailable();
    }

    /**
     * Dates with at least one free arrival time for the group, as "Y-m-d".
     *
     * @return list<string>
     */
    #[Computed]
    public function dates(): array
    {
        return array_map(fn (Carbon $date): string => $date->toDateString(), app(ReservationPlanner::class)->selectableDates($this->partySize));
    }

    /**
     * @return list<array{time: string, seats_left: int, is_available: bool}>
     */
    #[Computed]
    public function times(): array
    {
        if ($this->date === null || ! in_array($this->date, $this->dates, true)) {
            return [];
        }

        return app(ReservationPlanner::class)->timesOn(Carbon::parse($this->date), $this->partySize);
    }

    public function book(ReservationBooking $booking, ShopSettings $settings): void
    {
        $this->validate([
            'partySize' => ['required', 'integer', 'min:1', 'max:'.$settings->reservationMaxPartySize()],
            'date' => ['required', 'date_format:Y-m-d'],
            'time' => ['required', 'date_format:H:i'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'min:10', 'max:30', 'regex:/^[0-9+()\-\s]+$/'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'partySize' => __('persons'),
            'date' => __('date'),
            'time' => __('time'),
            'name' => __('name'),
            'email' => __('email address'),
            'phone' => __('phone number'),
            'notes' => __('notes'),
        ]);

        $throttleKey = 'reservation|'.request()->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::RESERVATIONS_PER_IP)) {
            $this->addError('time', __('Too many reservations in a short time. Please call us to reserve.'));

            return;
        }

        try {
            $reservation = $booking->book([
                'date' => (string) $this->date,
                'time' => (string) $this->time,
                'party_size' => $this->partySize,
                'name' => trim($this->name),
                'email' => trim($this->email),
                'phone' => trim($this->phone),
                'notes' => filled($this->notes) ? trim($this->notes) : null,
            ]);
        } catch (ShopException $exception) {
            unset($this->dates, $this->times);
            $this->time = null;
            $this->addError('time', $exception->getMessage());

            return;
        }

        RateLimiter::hit($throttleKey, 3600);

        $this->redirectRoute('reservations.show', $reservation, navigate: true);
    }

    private function keepTimeOnlyWhenAvailable(): void
    {
        $available = collect($this->times)->where('is_available', true)->pluck('time');

        if (! $available->contains($this->time)) {
            $this->time = null;
        }
    }

    public function render(ShopSettings $settings): View
    {
        return view('livewire.reservation-page', [
            'settings' => $settings,
        ])->title(__('Reserve a table'));
    }
}
