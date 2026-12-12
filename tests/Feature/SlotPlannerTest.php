<?php

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\OpeningException;
use App\Models\Order;
use App\Models\Setting;
use App\Models\TimeSlot;
use App\Services\ShopSettings;
use App\Services\SlotPlanner;
use App\Support\Slot;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SlotPlannerTest extends TestCase
{
    use RefreshDatabase;

    private const string TUESDAY = '2026-12-15';

    protected function setUp(): void
    {
        parent::setUp();

        // Monday 14 December, before opening: every Tuesday slot is far enough ahead.
        $this->travelTo(CarbonImmutable::parse('2026-12-14 12:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
    }

    public function test_pickup_slots_follow_the_opening_hours_up_to_the_last_pickup_time(): void
    {
        $times = $this->planner()->timesOn(CarbonImmutable::parse(self::TUESDAY), FulfilmentType::Pickup);

        $this->assertSame('17:00', $times[0]);
        $this->assertSame('17:15', $times[1]);
        $this->assertSame('20:45', end($times));
        $this->assertCount(16, $times);
    }

    public function test_delivery_can_stop_earlier_before_closing_than_pickup(): void
    {
        Setting::put('last_slot_before_closing_minutes', 15);
        Setting::put('delivery_last_slot_before_closing_minutes', 60);

        $this->assertSame('20:45', last($this->planner()->timesOn(CarbonImmutable::parse(self::TUESDAY), FulfilmentType::Pickup)));
        $this->assertSame('20:00', last($this->planner()->timesOn(CarbonImmutable::parse(self::TUESDAY), FulfilmentType::Delivery)));
    }

    public function test_delivery_moments_start_one_ride_after_opening(): void
    {
        $times = $this->planner()->timesOn(CarbonImmutable::parse(self::TUESDAY), FulfilmentType::Delivery);

        $this->assertSame(['17:30', '18:00', '18:30', '19:00', '19:30', '20:00', '20:30'], $times);
    }

    public function test_slots_sooner_than_the_preparation_time_cannot_be_chosen(): void
    {
        $this->travelTo(CarbonImmutable::parse(self::TUESDAY.' 17:10'));

        $today = $this->planner()->selectableDays(FulfilmentType::Pickup)[0];

        $this->assertTrue($today['date']->isSameDay(CarbonImmutable::parse(self::TUESDAY)));
        $this->assertSame('17:45', $today['slots'][0]->time());
    }

    public function test_pickup_and_delivery_each_have_their_own_order_lead_time(): void
    {
        $this->travelTo(CarbonImmutable::parse(self::TUESDAY.' 17:10'));
        Setting::put('preparation_minutes', 10);
        Setting::put('delivery_preparation_minutes', 60);

        $this->assertSame('17:30', $this->planner()->selectableDays(FulfilmentType::Pickup)[0]['slots'][0]->time());
        $this->assertSame('18:30', $this->planner()->selectableDays(FulfilmentType::Delivery)[0]['slots'][0]->time());
    }

    public function test_up_to_the_same_day_deadline_a_later_pickup_time_can_still_be_ordered(): void
    {
        Setting::put('pickup_same_day_order_deadline', '17:00');
        $this->travelTo(CarbonImmutable::parse(self::TUESDAY.' 17:00:59'));

        $this->assertContains('18:00', $this->selectableTimes(self::TUESDAY, FulfilmentType::Pickup));
    }

    public function test_after_the_same_day_deadline_only_later_days_can_be_ordered_for_pickup(): void
    {
        Setting::put('pickup_same_day_order_deadline', '17:00');
        $this->travelTo(CarbonImmutable::parse(self::TUESDAY.' 17:01'));

        $days = $this->planner()->selectableDays(FulfilmentType::Pickup);

        $this->assertSame('2026-12-16', $days[0]['date']->toDateString());
        $this->assertSame('17:00', $days[0]['slots'][0]->time());
        $this->assertTrue($this->planner()->find(self::TUESDAY, '18:00', FulfilmentType::Pickup)->isTooSoon);
        $this->assertContains('18:00', $this->selectableTimes(self::TUESDAY, FulfilmentType::Delivery));
    }

    public function test_a_full_slot_cannot_be_chosen(): void
    {
        Setting::put('pickup_slot_capacity', 2);
        Order::factory()->count(2)->paid()->inSlot(self::TUESDAY, '18:00')->create();

        $slot = $this->planner()->find(self::TUESDAY, '18:00', FulfilmentType::Pickup);

        $this->assertSame(2, $slot->booked);
        $this->assertTrue($slot->isFull());
        $this->assertFalse($slot->canTake());
        $this->assertNotContains('18:00', $this->selectableTimes(self::TUESDAY, FulfilmentType::Pickup));
        $this->assertContains('18:15', $this->selectableTimes(self::TUESDAY, FulfilmentType::Pickup));
    }

    public function test_pickup_and_delivery_have_their_own_maximum(): void
    {
        Setting::put('pickup_slot_capacity', 1);
        Setting::put('delivery_slot_capacity', 1);
        Order::factory()->paid()->inSlot(self::TUESDAY, '18:00')->create();

        $this->assertFalse($this->planner()->find(self::TUESDAY, '18:00', FulfilmentType::Pickup)->canTake());
        $this->assertTrue($this->planner()->find(self::TUESDAY, '18:00', FulfilmentType::Delivery)->canTake());
    }

    public function test_a_weekday_can_take_more_orders_than_the_general_maximum(): void
    {
        $saturday = '2026-12-19';
        Setting::put('pickup_slot_capacity', 5);
        Setting::put('delivery_slot_capacity', 3);
        Setting::put('pickup_slot_capacity_by_weekday', [6 => 8]);
        Setting::put('delivery_slot_capacity_by_weekday', [6 => null]);
        TimeSlot::create(['date' => $saturday, 'time' => '19:00', 'type' => FulfilmentType::Pickup, 'capacity_override' => 2]);

        $this->assertSame(8, $this->planner()->find($saturday, '18:00', FulfilmentType::Pickup)->capacity);
        $this->assertSame(3, $this->planner()->find($saturday, '18:00', FulfilmentType::Delivery)->capacity);
        $this->assertSame(5, $this->planner()->find(self::TUESDAY, '18:00', FulfilmentType::Pickup)->capacity);
        $this->assertSame(2, $this->planner()->find($saturday, '19:00', FulfilmentType::Pickup)->capacity);
    }

    public function test_failed_expired_and_abandoned_payments_give_the_place_back(): void
    {
        Setting::put('payment_hold_minutes', 20);
        $inSlot = Order::factory()->inSlot(self::TUESDAY, '18:00');

        $inSlot->create(['payment_status' => PaymentStatus::Open]);
        $inSlot->create(['payment_status' => PaymentStatus::Failed, 'status' => OrderStatus::Cancelled]);
        $inSlot->create(['payment_status' => PaymentStatus::Expired, 'status' => OrderStatus::Cancelled]);
        $inSlot->create(['payment_status' => PaymentStatus::Open, 'created_at' => now()->subMinutes(21)]);
        $inSlot->paid()->create(['status' => OrderStatus::Cancelled, 'payment_status' => PaymentStatus::Refunded]);
        $inSlot->paid()->create();

        $this->assertSame(2, $this->planner()->find(self::TUESDAY, '18:00', FulfilmentType::Pickup)->booked);
    }

    public function test_capacity_counts_kitchen_points_when_switched_on(): void
    {
        Setting::put('pickup_slot_capacity', 10);
        Order::factory()->paid()->inSlot(self::TUESDAY, '18:00')->create(['capacity_weight' => 7]);

        $slot = $this->planner()->find(self::TUESDAY, '18:00', FulfilmentType::Pickup);

        $this->assertSame(3, $slot->remaining());
        $this->assertTrue($slot->canTake(3));
        $this->assertFalse($slot->canTake(4));
    }

    public function test_the_owner_can_lower_the_maximum_or_close_a_slot(): void
    {
        TimeSlot::factory()->create(['date' => self::TUESDAY, 'time' => '18:00', 'capacity_override' => 1]);
        TimeSlot::factory()->create(['date' => self::TUESDAY, 'time' => '18:15', 'is_closed' => true]);
        Order::factory()->paid()->inSlot(self::TUESDAY, '18:00')->create();

        $times = $this->selectableTimes(self::TUESDAY, FulfilmentType::Pickup);

        $this->assertNotContains('18:00', $times);
        $this->assertNotContains('18:15', $times);
        $this->assertContains('18:30', $times);
        $this->assertTrue($this->planner()->find(self::TUESDAY, '18:15', FulfilmentType::Pickup)->isClosed);
    }

    public function test_exception_days_close_the_kitchen_or_change_its_hours(): void
    {
        OpeningException::create(['date' => self::TUESDAY, 'is_closed' => true]);
        OpeningException::create(['date' => '2026-12-16', 'is_closed' => false, 'opens' => '12:00', 'closes' => '14:00']);

        $this->assertSame([], $this->planner()->timesOn(CarbonImmutable::parse(self::TUESDAY), FulfilmentType::Pickup));

        $wednesday = $this->planner()->timesOn(CarbonImmutable::parse('2026-12-16'), FulfilmentType::Pickup);
        $this->assertSame('12:00', $wednesday[0]);
        $this->assertSame('13:45', end($wednesday));
    }

    public function test_separate_kitchen_hours_replace_the_opening_hours(): void
    {
        Setting::put('kitchen_hours_enabled', true);
        Setting::put('kitchen_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '18:00', 'closes' => '20:00'], range(1, 7)));

        $times = $this->planner()->timesOn(CarbonImmutable::parse(self::TUESDAY), FulfilmentType::Pickup);

        $this->assertSame('18:00', $times[0]);
        $this->assertSame('19:45', end($times));
    }

    public function test_guests_can_order_only_the_set_number_of_days_ahead(): void
    {
        Setting::put('order_days_ahead', 2);

        $dates = array_map(fn (array $day): string => $day['date']->toDateString(), $this->planner()->selectableDays(FulfilmentType::Pickup));

        $this->assertSame(['2026-12-14', '2026-12-15', '2026-12-16'], $dates);
    }

    public function test_there_are_no_slots_during_a_holiday(): void
    {
        Setting::put('holidays', [['starts_on' => '2026-12-10', 'ends_on' => self::TUESDAY, 'message' => null]]);

        $dates = array_map(fn (array $day): string => $day['date']->toDateString(), $this->planner()->selectableDays(FulfilmentType::Pickup));

        $this->assertSame(['2026-12-16'], $dates);
    }

    public function test_a_planned_holiday_only_closes_its_own_days(): void
    {
        Setting::put('holidays', [
            ['starts_on' => '2026-12-16', 'ends_on' => '2026-12-16', 'message' => null],
            ['starts_on' => '2027-01-01', 'ends_on' => '2027-02-03', 'message' => null],
        ]);

        $dates = array_map(fn (array $day): string => $day['date']->toDateString(), $this->planner()->selectableDays(FulfilmentType::Pickup));

        $this->assertSame(['2026-12-14', '2026-12-15'], $dates);
        $this->assertFalse(app(ShopSettings::class)->holidayModeActive());
        $this->assertTrue(app(ShopSettings::class)->isHolidayOn(CarbonImmutable::parse('2027-02-03')));
        $this->assertFalse(app(ShopSettings::class)->isHolidayOn(CarbonImmutable::parse('2027-02-04')));
    }

    public function test_each_holiday_shows_its_own_message_while_it_runs(): void
    {
        Setting::put('holidays', [
            ['starts_on' => '2026-12-14', 'ends_on' => '2026-12-15', 'message' => 'Kerstpauze'],
            ['starts_on' => '2027-01-01', 'ends_on' => '2027-02-03', 'message' => null],
        ]);
        $settings = app(ShopSettings::class);

        $this->assertSame('Kerstpauze', $settings->holidayMessage());

        $this->travelTo(CarbonImmutable::parse('2027-01-10 12:00'));

        $this->assertSame(__('We are closed until :date.', ['date' => '3 februari']), $settings->holidayMessage());
        $this->assertSame('2027-02-03', $settings->holidayUntil()->toDateString());
    }

    private function planner(): SlotPlanner
    {
        return app(SlotPlanner::class);
    }

    /**
     * @return list<string>
     */
    private function selectableTimes(string $date, FulfilmentType $type): array
    {
        foreach ($this->planner()->selectableDays($type) as $day) {
            if ($day['date']->toDateString() === $date) {
                return array_map(fn (Slot $slot): string => $slot->time(), $day['slots']);
            }
        }

        return [];
    }
}
