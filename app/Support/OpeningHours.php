<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * Weekly opening hours as stored in the settings: one entry per ISO weekday (1 = Monday).
 *
 * @phpstan-type Day array{day: int, is_open: bool, opens: ?string, closes: ?string}
 */
class OpeningHours
{
    /**
     * @param  list<Day>  $days
     */
    public function __construct(private readonly array $days) {}

    /**
     * @return list<Day>
     */
    public static function defaultDays(): array
    {
        return array_map(fn (int $day): array => [
            'day' => $day,
            'is_open' => $day !== 1,
            'opens' => '16:30',
            'closes' => '21:30',
        ], range(1, 7));
    }

    /**
     * @return Day
     */
    public function forDay(int $isoWeekday): array
    {
        foreach ($this->days as $day) {
            if ((int) $day['day'] === $isoWeekday) {
                return $day;
            }
        }

        return ['day' => $isoWeekday, 'is_open' => false, 'opens' => null, 'closes' => null];
    }

    /**
     * @return array{opens: string, closes: string}|null Null when closed that day.
     */
    public function hoursOn(int $isoWeekday): ?array
    {
        $day = $this->forDay($isoWeekday);

        if (! $day['is_open'] || ! $day['opens'] || ! $day['closes']) {
            return null;
        }

        return ['opens' => $day['opens'], 'closes' => $day['closes']];
    }

    public function isOpenAt(Carbon $moment): bool
    {
        $day = $this->forDay($moment->isoWeekday());

        if (! $day['is_open'] || ! $day['opens'] || ! $day['closes']) {
            return false;
        }

        $time = $moment->format('H:i');

        return $time >= $day['opens'] && $time < $day['closes'];
    }

    /**
     * Rows for display, e.g. ["Monday", "09:00 – 18:00"], with consecutive equal days kept separate for clarity.
     *
     * @return list<array{label: string, hours: string, is_today: bool}>
     */
    public function rows(): array
    {
        return array_map(function (int $isoWeekday): array {
            $day = $this->forDay($isoWeekday);

            return [
                'label' => Carbon::now()->startOfWeek()->addDays($isoWeekday - 1)->translatedFormat('l'),
                'hours' => $day['is_open'] && $day['opens'] && $day['closes'] ? "{$day['opens']} – {$day['closes']}" : __('Closed'),
                'is_today' => now()->isoWeekday() === $isoWeekday,
            ];
        }, range(1, 7));
    }
}
