<?php

namespace App\Services;

use App\Models\OpeningException;
use App\Models\Reservation;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Which arrival times guests can reserve a table for: within the opening hours (after exception days and
 * holiday mode), not too close to closing or to now, and with room for the group in that time slot.
 */
class ReservationPlanner
{
    public function __construct(private readonly ShopSettings $settings) {}

    /**
     * Opening hours of the restaurant on a date. Unlike the kitchen hours for orders, these are the hours
     * guests can sit at a table.
     *
     * @return array{opens: string, closes: string}|null Null when closed.
     */
    public function hoursOn(CarbonInterface $date): ?array
    {
        if ($this->settings->isHolidayOn($date) || $this->settings->reservationsClosedOn($date)) {
            return null;
        }

        $exception = OpeningException::query()->whereDate('date', $date->toDateString())->first();

        if ($exception !== null) {
            if ($exception->is_closed || blank($exception->opens) || blank($exception->closes)) {
                return null;
            }

            return ['opens' => $exception->opens, 'closes' => $exception->closes];
        }

        return $this->settings->openingHours()->hoursOn($date->isoWeekday());
    }

    /**
     * Arrival times on a date with the seats left in each, for a group of this size.
     *
     * @return list<array{time: string, seats_left: int, is_available: bool}>
     */
    public function timesOn(CarbonInterface $date, int $partySize): array
    {
        $hours = $this->hoursOn($date);

        if ($hours === null || ! $this->isWithinBookingWindow($date)) {
            return [];
        }

        $step = $this->settings->reservationSlotMinutes();
        $opens = Carbon::parse($date->toDateString().' '.$hours['opens']);
        $lastArrival = Carbon::parse($date->toDateString().' '.$hours['closes'])
            ->subMinutes($this->settings->reservationLastBeforeClosingMinutes());
        $earliest = now()->addMinutes($this->settings->reservationMinNoticeMinutes());
        $booked = $this->bookedGuests($date);
        $capacity = $this->settings->reservationGuestsPerSlot();

        $times = [];
        for ($moment = $opens->copy(); $moment->lte($lastArrival); $moment->addMinutes($step)) {
            if ($moment->lt($earliest)) {
                continue;
            }

            $time = $moment->format('H:i');
            $seatsLeft = max(0, $capacity - ($booked[$time] ?? 0));
            $times[] = ['time' => $time, 'seats_left' => $seatsLeft, 'is_available' => $seatsLeft >= $partySize];
        }

        return $times;
    }

    public function isAvailable(CarbonInterface $date, string $time, int $partySize): bool
    {
        if ($partySize < 1 || $partySize > $this->settings->reservationMaxPartySize()) {
            return false;
        }

        foreach ($this->timesOn($date, $partySize) as $option) {
            if ($option['time'] === $time) {
                return $option['is_available'];
            }
        }

        return false;
    }

    /**
     * The dates a guest can pick from, today first; closed days are left out.
     *
     * @return list<Carbon>
     */
    public function selectableDates(int $partySize = 1): array
    {
        $dates = [];

        for ($offset = 0; $offset <= $this->settings->reservationDaysAhead(); $offset++) {
            $date = today()->addDays($offset);

            if (collect($this->timesOn($date, $partySize))->contains('is_available', true)) {
                $dates[] = $date;
            }
        }

        return $dates;
    }

    /**
     * Guests per arrival time on a date, cancelled reservations left out.
     *
     * @return array<string, int>
     */
    public function bookedGuests(CarbonInterface $date): array
    {
        return Reservation::query()
            ->takingSeats()
            ->whereDate('date', $date->toDateString())
            ->selectRaw('time, SUM(party_size) as guests')
            ->groupBy('time')
            ->pluck('guests', 'time')
            ->map(fn ($guests): int => (int) $guests)
            ->all();
    }

    private function isWithinBookingWindow(CarbonInterface $date): bool
    {
        return $date->gte(today()) && $date->lte(today()->addDays($this->settings->reservationDaysAhead()));
    }
}
