<?php

namespace App\Services;

use App\Enums\FulfilmentType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentProvider;
use App\Models\Setting;
use App\Support\OpeningHours;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;

/**
 * Typed access to the settings the owner manages under "Settings" in the admin.
 */
class ShopSettings
{
    public const int HOLIDAY_POPUP_DAYS_BEFORE = 14;

    private const string MOLLIE_API_KEY = 'mollie_api_key';

    private const string PAYNL_API_TOKEN = 'paynl_api_token';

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
        'online_payment_enabled' => true,
        'pickup_cash_enabled' => false,
        'pickup_card_enabled' => false,
        'delivery_card_enabled' => false,
        'delivery_enabled' => true,
        'pickup_slot_minutes' => 15,
        'pickup_slot_capacity' => 4,
        'delivery_slot_minutes' => 30,
        'delivery_slot_capacity' => 3,
        'pickup_slot_capacity_by_weekday' => null,
        'delivery_slot_capacity_by_weekday' => null,
        'preparation_minutes' => 30,
        'delivery_preparation_minutes' => 45,
        'last_slot_before_closing_minutes' => 15,
        'delivery_last_slot_before_closing_minutes' => null,
        'pickup_same_day_order_deadline' => null,
        'delivery_same_day_order_deadline' => null,
        'order_days_ahead' => 2,
        'capacity_in_points' => false,
        'payment_hold_minutes' => 20,
        'tips_enabled' => false,
        'payment_provider' => 'mollie',
        'paynl_at_code' => null,
        'paynl_service_id' => null,
        'paynl_test_mode' => false,
        'show_order_status' => true,
        'kitchen_hours_enabled' => false,
        'kitchen_hours' => null,
        'holidays' => null,
        'holiday_accepts_orders' => false,
        'show_opening_hours' => true,
        'opening_hours' => null,
        'menu_card_intro' => null,
        'reservations_enabled' => true,
        'reservations_need_confirmation' => false,
        'reservations_closed_dates' => null,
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
        foreach (FulfilmentType::cases() as $type) {
            $values["{$type->value}_slot_capacity_by_weekday"] = $this->slotCapacityByWeekday($type);
        }

        $values['delivery_last_slot_before_closing_minutes'] = $this->lastSlotBeforeClosingMinutes(FulfilmentType::Delivery);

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

    /**
     * Payment methods a guest can choose for this fulfilment type, online first. Cash is never offered for delivery,
     * and online only once the payment provider is set up.
     *
     * @return list<PaymentMethod>
     */
    public function paymentMethodsFor(FulfilmentType $type): array
    {
        $methods = $this->onlinePaymentAvailable() ? [PaymentMethod::Online] : [];

        if ($type === FulfilmentType::Pickup && $this->get('pickup_cash_enabled')) {
            $methods[] = PaymentMethod::Cash;
        }

        if ($this->get($type === FulfilmentType::Pickup ? 'pickup_card_enabled' : 'delivery_card_enabled')) {
            $methods[] = PaymentMethod::Card;
        }

        return $methods;
    }

    /**
     * Online payment needs both the switch on and a payment provider that is set up.
     */
    public function onlinePaymentAvailable(): bool
    {
        return (bool) $this->get('online_payment_enabled') && $this->paymentProviderIsSetUp();
    }

    public function paymentProvider(): PaymentProvider
    {
        return PaymentProvider::tryFrom((string) $this->get('payment_provider')) ?? PaymentProvider::Mollie;
    }

    public function paymentProviderIsSetUp(): bool
    {
        return match ($this->paymentProvider()) {
            PaymentProvider::Mollie => $this->mollieApiKey() !== null,
            PaymentProvider::PayNl => $this->payNlCredentials() !== null,
        };
    }

    /**
     * What the owner saved in the admin, or else the PAYNL_* values from the environment.
     *
     * @return array{at_code: string, token: string, service_id: string, test_mode: bool}|null
     */
    public function payNlCredentials(): ?array
    {
        $atCode = (string) ($this->get('paynl_at_code') ?: config('services.paynl.at_code'));
        $serviceId = (string) ($this->get('paynl_service_id') ?: config('services.paynl.service_id'));
        $token = (string) $this->payNlApiToken();

        if ($atCode === '' || $serviceId === '' || $token === '') {
            return null;
        }

        return [
            'at_code' => $atCode,
            'token' => $token,
            'service_id' => $serviceId,
            'test_mode' => (bool) ($this->get('paynl_test_mode') || config('services.paynl.test_mode')),
        ];
    }

    public function payNlApiToken(): ?string
    {
        $stored = Setting::allValues()[self::PAYNL_API_TOKEN] ?? null;

        if (filled($stored)) {
            try {
                return Crypt::decryptString((string) $stored);
            } catch (DecryptException) {
                return null;
            }
        }

        return filled(config('services.paynl.token')) ? (string) config('services.paynl.token') : null;
    }

    /**
     * Saved encrypted and kept out of DEFAULTS, like the Mollie key.
     */
    public function storePayNlApiToken(string $token): void
    {
        Setting::put(self::PAYNL_API_TOKEN, Crypt::encryptString(trim($token)));
    }

    public function forgetPayNlApiToken(): void
    {
        Setting::query()->where('key', self::PAYNL_API_TOKEN)->delete();
    }

    public function hasStoredPayNlApiToken(): bool
    {
        return filled(Setting::allValues()[self::PAYNL_API_TOKEN] ?? null);
    }

    /**
     * The Mollie API key the owner saved in the admin, or MOLLIE_KEY from the environment.
     */
    public function mollieApiKey(): ?string
    {
        $stored = Setting::allValues()[self::MOLLIE_API_KEY] ?? null;

        if (filled($stored)) {
            try {
                return Crypt::decryptString((string) $stored);
            } catch (DecryptException) {
                return null;
            }
        }

        return filled(config('mollie.key')) ? (string) config('mollie.key') : null;
    }

    /**
     * Saves the Mollie API key encrypted. It is kept out of DEFAULTS, so all() never sends it to the settings form.
     */
    public function storeMollieApiKey(string $apiKey): void
    {
        Setting::put(self::MOLLIE_API_KEY, Crypt::encryptString(trim($apiKey)));
    }

    public function forgetMollieApiKey(): void
    {
        Setting::query()->where('key', self::MOLLIE_API_KEY)->delete();
    }

    public function hasStoredMollieApiKey(): bool
    {
        return filled(Setting::allValues()[self::MOLLIE_API_KEY] ?? null);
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
        $weekdayCapacity = $date ? $this->slotCapacityByWeekday($type)[$date->isoWeekday()] : null;

        return max(0, $weekdayCapacity ?? (int) $this->get($type === FulfilmentType::Pickup ? 'pickup_slot_capacity' : 'delivery_slot_capacity'));
    }

    /**
     * Maximum per ISO weekday (1 = Monday); null means that day uses the general maximum.
     *
     * @return array<int, ?int>
     */
    public function slotCapacityByWeekday(FulfilmentType $type): array
    {
        $stored = (array) $this->get("{$type->value}_slot_capacity_by_weekday");
        $capacities = [];

        foreach (range(1, 7) as $day) {
            $value = $stored[$day] ?? $stored[(string) $day] ?? null;
            $capacities[$day] = is_numeric($value) ? max(0, (int) $value) : null;
        }

        return $capacities;
    }

    /**
     * How long before a slot starts guests can still order for it; later the slot is no longer offered.
     */
    public function orderLeadMinutes(FulfilmentType $type): int
    {
        return max(0, (int) $this->get($type === FulfilmentType::Pickup ? 'preparation_minutes' : 'delivery_preparation_minutes'));
    }

    /**
     * The last slot starts this many minutes before closing, e.g. 15: at 22:00 closing the last slot is 21:45.
     * Delivery falls back to the pickup value until it has its own.
     */
    public function lastSlotBeforeClosingMinutes(FulfilmentType $type): int
    {
        $minutes = $type === FulfilmentType::Delivery ? $this->get('delivery_last_slot_before_closing_minutes') : null;

        return max(0, (int) ($minutes ?? $this->get('last_slot_before_closing_minutes')));
    }

    /**
     * Time of day ("H:i") up to and including which guests can order for that same day, or null without a deadline.
     * Orders placed before it may still be for a later slot, e.g. ordered at 16:55 for 18:00.
     */
    public function sameDayOrderDeadline(FulfilmentType $type): ?string
    {
        $deadline = $this->get("{$type->value}_same_day_order_deadline");

        return blank($deadline) ? null : substr((string) $deadline, 0, 5);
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

    /**
     * Whether guests see how far their order is (received, in the kitchen, ready). Off while the kitchen does not
     * keep the statuses up to date yet; the order itself, its time and the confirmation stay visible.
     */
    public function showsOrderStatus(): bool
    {
        return (bool) $this->get('show_order_status');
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
     * Holiday periods, sorted by start date. Each closes the kitchen from and including its first day
     * up to and including its last day; outside them the normal hours apply.
     *
     * The popup announces a holiday from announce_from, or HOLIDAY_POPUP_DAYS_BEFORE days ahead when that is empty.
     *
     * @return list<array{starts_on: string, ends_on: string, announce_from: string, message: ?string}>
     */
    public function holidays(): array
    {
        $holidays = [];

        foreach ((array) $this->get('holidays') as $holiday) {
            if (blank($holiday['starts_on'] ?? null) || blank($holiday['ends_on'] ?? null)) {
                continue;
            }

            $startsOn = Carbon::parse($holiday['starts_on']);

            $holidays[] = [
                'starts_on' => $startsOn->toDateString(),
                'ends_on' => Carbon::parse($holiday['ends_on'])->toDateString(),
                'announce_from' => filled($holiday['announce_from'] ?? null)
                    ? Carbon::parse($holiday['announce_from'])->toDateString()
                    : $startsOn->copy()->subDays(self::HOLIDAY_POPUP_DAYS_BEFORE)->toDateString(),
                'message' => filled($holiday['message'] ?? null) ? (string) $holiday['message'] : null,
            ];
        }

        usort($holidays, fn (array $a, array $b): int => $a['starts_on'] <=> $b['starts_on']);

        return $holidays;
    }

    /**
     * The holiday period that covers this date (default today), if any.
     *
     * @return array{starts_on: string, ends_on: string, announce_from: string, message: ?string}|null
     */
    public function holidayOn(?CarbonInterface $date = null): ?array
    {
        $day = ($date ?? now())->toDateString();

        foreach ($this->holidays() as $holiday) {
            if ($holiday['starts_on'] <= $day && $day <= $holiday['ends_on']) {
                return $holiday;
            }
        }

        return null;
    }

    /**
     * The holiday the popup announces today: the first one that is running or whose announcement has started.
     *
     * @return array{starts_on: string, ends_on: string, announce_from: string, message: ?string}|null
     */
    public function announcedHoliday(): ?array
    {
        $today = now()->toDateString();

        foreach ($this->holidays() as $holiday) {
            if ($holiday['announce_from'] <= $today && $today <= $holiday['ends_on']) {
                return $holiday;
            }
        }

        return null;
    }

    /**
     * Whether today falls in a holiday period: the website then shows the holiday notice.
     */
    public function holidayModeActive(): bool
    {
        return $this->holidayOn() !== null;
    }

    /**
     * Last closed day of the current holiday.
     */
    public function holidayUntil(): ?Carbon
    {
        $holiday = $this->holidayOn();

        return $holiday === null ? null : Carbon::parse($holiday['ends_on'])->startOfDay();
    }

    public function holidayMessage(): string
    {
        $holiday = $this->holidayOn();

        if (filled($holiday['message'] ?? null)) {
            return (string) $holiday['message'];
        }

        return $holiday !== null
            ? __('We are closed until :date.', ['date' => Carbon::parse($holiday['ends_on'])->translatedFormat('j F')])
            : __('We are closed for now.');
    }

    /**
     * During a holiday the owner chooses whether guests can still order for a date after it.
     */
    public function acceptsOrders(): bool
    {
        return ! $this->holidayModeActive() || (bool) $this->get('holiday_accepts_orders');
    }

    /**
     * Whether the restaurant is closed for holiday on this date, also for a holiday that has not started yet.
     */
    public function isHolidayOn(CarbonInterface $date): bool
    {
        return $this->holidayOn($date) !== null;
    }

    public function reservationsEnabled(): bool
    {
        return (bool) $this->get('reservations_enabled');
    }

    /**
     * When on, a new reservation waits until the restaurant confirms or declines it.
     */
    public function reservationsNeedConfirmation(): bool
    {
        return (bool) $this->get('reservations_need_confirmation');
    }

    /**
     * Dates ("Y-m-d") on which guests cannot reserve online, from today on and sorted. Ordering is not affected.
     *
     * @return list<string>
     */
    public function closedReservationDates(): array
    {
        $dates = array_filter((array) $this->get('reservations_closed_dates'), fn (mixed $date): bool => is_string($date) && $date >= today()->toDateString());
        sort($dates);

        return array_values(array_unique($dates));
    }

    public function reservationsClosedOn(CarbonInterface $date): bool
    {
        return in_array($date->toDateString(), $this->closedReservationDates(), true);
    }

    public function closeReservationsOn(CarbonInterface $date): void
    {
        $this->update(['reservations_closed_dates' => array_values(array_unique([...$this->closedReservationDates(), $date->toDateString()]))]);
    }

    public function reopenReservationsOn(CarbonInterface $date): void
    {
        $this->update(['reservations_closed_dates' => array_values(array_diff($this->closedReservationDates(), [$date->toDateString()]))]);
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
