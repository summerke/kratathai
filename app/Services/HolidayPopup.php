<?php

namespace App\Services;

use App\Enums\AnnouncementDisplay;
use App\Enums\AnnouncementType;
use App\Models\Announcement;
use Illuminate\Support\Carbon;

/**
 * Builds the popup for a planned holiday from the holiday list, so the owner does not keep a separate popup up to date.
 */
class HolidayPopup
{
    /**
     * How far past a holiday to look for the day the restaurant opens again.
     */
    private const int DAYS_TO_SEARCH_FOR_REOPENING = 60;

    public function __construct(
        private readonly ShopSettings $settings,
        private readonly ReservationPlanner $openingDays,
    ) {}

    /**
     * The popup for the holiday announced today, as an unsaved announcement; null when no holiday is announced.
     */
    public function current(): ?Announcement
    {
        $holiday = $this->settings->announcedHoliday();

        if ($holiday === null) {
            return null;
        }

        $startsOn = Carbon::parse($holiday['starts_on']);
        $endsOn = Carbon::parse($holiday['ends_on']);
        $lines = [
            __(':shop is closed from :start until and including :end.', [
                'shop' => $this->settings->shopName(),
                'start' => $startsOn->translatedFormat('j F'),
                'end' => $endsOn->translatedFormat('j F Y'),
            ]),
        ];
        $reopensOn = $this->reopensOn($endsOn);

        if ($reopensOn !== null) {
            $lines[] = __('We are open again on :date.', ['date' => $reopensOn->translatedFormat('l j F Y')]);
        }

        $lines[] = '';
        $lines[] = filled($holiday['message']) ? $holiday['message'] : __('See you then!');

        return new Announcement([
            'title' => __('Holiday'),
            'body' => implode("\n", $lines),
            'type' => AnnouncementType::Info,
            'display' => AnnouncementDisplay::Popup,
            'is_dismissible' => true,
        ]);
    }

    /**
     * First day after the holiday with opening hours, skipping closed weekdays, exception days and a next holiday.
     */
    private function reopensOn(Carbon $endsOn): ?Carbon
    {
        foreach (range(1, self::DAYS_TO_SEARCH_FOR_REOPENING) as $offset) {
            $day = $endsOn->copy()->addDays($offset);

            if ($this->openingDays->hoursOn($day) !== null) {
                return $day;
            }
        }

        return null;
    }
}
