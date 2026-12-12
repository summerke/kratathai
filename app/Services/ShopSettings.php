<?php

namespace App\Services;

use App\Enums\FulfilmentType;
use App\Models\Setting;
use App\Support\OpeningHours;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Typed access to the settings the owner manages under "Settings" in the admin.
 */
class ShopSettings
{
    /**
     * @var array<string, mixed>
     */
    public const array DEFAULTS = [
        'shop_name' => 'Krata Thai',
        'shop_tagline' => null,
        'contact_email' => null,
        'contact_phone' => null,
        'address' => null,
        'order_notification_email' => null,
        'pickup_enabled' => true,
        'delivery_enabled' => true,
        'pickup_slot_minutes' => 15,
        'pickup_slot_capacity' => 4,
        'delivery_slot_minutes' => 30,
        'delivery_slot_capacity' => 3,
        'slot_capacity_by_weekday' => null,
        'preparation_minutes' => 30,
        'delivery_preparation_minutes' => 45,
        'last_slot_before_closing_minutes' => 15,
        'order_days_ahead' => 2,
        'capacity_in_points' => false,
        'payment_hold_minutes' => 20,
        'tips_enabled' => false,
        'kitchen_hours_enabled' => false,
        'kitchen_hours' => null,
        'holiday_mode_enabled' => false,
        'holiday_message' => null,
        'holiday_until' => null,
        'holiday_accepts_orders' => false,
        'show_opening_hours' => true,
        'opening_hours' => null,
        'menu_card_intro' => null,
        'reservations_enabled' => true,
        'reservation_slot_minutes' => 30,
        'reservation_guests_per_slot' => 20,
        'reservation_max_party_size' => 10,
        'reservation_last_before_closing_minutes' => 90,
        'reservation_min_notice_minutes' => 60,
        'reservation_days_ahead' => 60,
    ];

    public function get(string $key): mixed
    {
        return Setting::allValues()[$key] ?? self::DEFAULTS[$key] ?? null;
    }

    /**
     * @return array<string, mixed>
     */
    public function all(): array
    {
        $values = array_merge(self::DEFAULTS, array_intersect_key(Setting::allValues(), self::DEFAULTS));
        $values['opening_hours'] ??= OpeningHours::defaultDays();
        $values['kitchen_hours'] ??= $values['opening_hours'];
        $values['slot_capacity_by_weekday'] = $this->slotCapacityByWeekday();

        return $values;
    }

    /**
     * @param  array<string, mixed>  $values
     */
    public function update(array $values): void
    {
        foreach (array_intersect_key($values, self::DEFAULTS) as $key => $value) {
            Setting::put($key, $value);
        }
    }

    public function openingHours(): OpeningHours
    {
        return new OpeningHours($this->get('opening_hours') ?: OpeningHours::defaultDays());
    }

    public function showOpeningHours(): bool
    {
        return (bool) $this->get('show_opening_hours');
    }

    /**
     * Hours in which orders are prepared: the separate kitchen hours when switched on, else the opening hours.
     */
    public function kitchenHours(): OpeningHours
    {
        if ($this->get('kitchen_hours_enabled') && $this->get('kitchen_hours')) {
            return new OpeningHours($this->get('kitchen_hours'));
        }

        return $this->openingHours();
    }

    public function shopName(): string
    {
        return (string) $this->get('shop_name');
    }

    public function fulfilmentEnabled(FulfilmentType $type): bool
    {
        return (bool) $this->get($type === FulfilmentType::Pickup ? 'pickup_enabled' : 'delivery_enabled');
    }

    /**
     * @return list<FulfilmentType>
     */
    public function enabledFulfilmentTypes(): array
    {
        return array_values(array_filter(FulfilmentType::cases(), fn (FulfilmentType $type): bool => $this->fulfilmentEnabled($type)));
    }

    public function slotMinutes(FulfilmentType $type): int
    {
        return max(5, (int) $this->get($type === FulfilmentType::Pickup ? 'pickup_slot_minutes' : 'delivery_slot_minutes'));
    }

    /**
     * Maximum per slot, in orders or in kitchen points (see capacityInPoints()).
     *
     * With a date, the maximum set for that weekday wins over the general one, so busier days can take more.
     */
    public function slotCapacity(FulfilmentType $type, ?CarbonInterface $date = null): int
    {
        $weekdayCapacity = $date ? $this->slotCapacityByWeekday()[$date->isoWeekday() - 1][$type->value] : null;

        return max(0, $weekdayCapacity ?? (int) $this->get($type === FulfilmentType::Pickup ? 'pickup_slot_capacity' : 'delivery_slot_capacity'));
    }

    /**
     * One row per ISO weekday (Monday first); null means that day uses the general maximum.
     *
     * @return list<array{day: int, pickup: ?int, delivery: ?int}>
     */
    public function slotCapacityByWeekday(): array
    {
        $stored = collect((array) $this->get('slot_capacity_by_weekday'))->keyBy('day');

        return array_map(function (int $day) use ($stored): array {
            $row = (array) $stored->get($day, []);

            return [
                'day' => $day,
                'pickup' => is_numeric($row['pickup'] ?? null) ? (int) $row['pickup'] : null,
                'delivery' => is_numeric($row['delivery'] ?? null) ? (int) $row['delivery'] : null,
            ];
        }, range(1, 7));
    }

    /**
     * How long before a slot starts guests can still order for it; later the slot is no longer offered.
     */
    public function orderLeadMinutes(FulfilmentType $type): int
    {
        return max(0, (int) $this->get($type === FulfilmentType::Pickup ? 'preparation_minutes' : 'delivery_preparation_minutes'));
    }

    public function lastSlotBeforeClosingMinutes(): int
    {
        return max(0, (int) $this->get('last_slot_before_closing_minutes'));
    }

    public function orderDaysAhead(): int
    {
        return max(0, (int) $this->get('order_days_ahead'));
    }

    /**
     * Off: every order counts as 1 in its slot. On: an order counts the kitchen points of its dishes.
     */
    public function capacityInPoints(): bool
    {
        return (bool) $this->get('capacity_in_points');
    }

    /**
     * How long an order awaiting payment keeps its place in a slot.
     */
    public function paymentHoldMinutes(): int
    {
        return max(5, (int) $this->get('payment_hold_minutes'));
    }

    public function tipsEnabled(): bool
    {
        return (bool) $this->get('tips_enabled');
    }

    public function orderNotificationEmail(): ?string
    {
        return $this->get('order_notification_email') ?: $this->get('contact_email');
    }

    /**
     * Holiday mode switches itself off after the "until" date has passed.
     */
    public function holidayModeActive(): bool
    {
        if (! $this->get('holiday_mode_enabled')) {
            return false;
        }

        $until = $this->holidayUntil();

        return $until === null || now()->startOfDay()->lte($until);
    }

    public function holidayUntil(): ?Carbon
    {
        $until = $this->get('holiday_until');

        return $until ? Carbon::parse($until)->startOfDay() : null;
    }

    public function holidayMessage(): string
    {
        $message = $this->get('holiday_message');

        if (filled($message)) {
            return (string) $message;
        }

        return $this->holidayUntil()
            ? __('We are closed until :date.', ['date' => $this->holidayUntil()->translatedFormat('j F')])
            : __('We are closed for now.');
    }

    /**
     * During holiday mode the owner chooses whether guests can still order for a date after the holiday.
     */
    public function acceptsOrders(): bool
    {
        return ! $this->holidayModeActive() || (bool) $this->get('holiday_accepts_orders');
    }

    /**
     * Whether the restaurant is closed for holiday on this date.
     */
    public function isHolidayOn(CarbonInterface $date): bool
    {
        if (! $this->holidayModeActive()) {
            return false;
        }

        $until = $this->holidayUntil();

        return $until === null || $date->toDateString() <= $until->toDateString();
    }

    public function reservationsEnabled(): bool
    {
        return (bool) $this->get('reservations_enabled');
    }

    public function reservationSlotMinutes(): int
    {
        return max(15, (int) $this->get('reservation_slot_minutes'));
    }

    /**
     * Guests that may arrive in one reservation slot, all reservations together.
     */
    public function reservationGuestsPerSlot(): int
    {
        return max(0, (int) $this->get('reservation_guests_per_slot'));
    }

    /**
     * Larger groups are asked to call, so the restaurant can plan the table and the menu with them.
     */
    public function reservationMaxPartySize(): int
    {
        return max(1, (int) $this->get('reservation_max_party_size'));
    }

    public function reservationLastBeforeClosingMinutes(): int
    {
        return max(0, (int) $this->get('reservation_last_before_closing_minutes'));
    }

    public function reservationMinNoticeMinutes(): int
    {
        return max(0, (int) $this->get('reservation_min_notice_minutes'));
    }

    public function reservationDaysAhead(): int
    {
        return max(0, (int) $this->get('reservation_days_ahead'));
    }
}
