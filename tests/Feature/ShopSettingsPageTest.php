<?php

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Filament\Pages\ShopSettingsPage;
use App\Models\User;
use App\Services\ShopSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ShopSettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pickup_and_delivery_each_get_their_own_maximum_per_weekday_and_last_time(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.pickup_slot_capacity_by_weekday.6', '9')
            ->set('data.delivery_slot_capacity_by_weekday.6', '4')
            ->set('data.last_slot_before_closing_minutes', '15')
            ->set('data.delivery_last_slot_before_closing_minutes', '45')
            ->call('save')
            ->assertHasNoFormErrors();

        $settings = app(ShopSettings::class);
        $this->assertSame(9, $settings->slotCapacityByWeekday(FulfilmentType::Pickup)[6]);
        $this->assertNull($settings->slotCapacityByWeekday(FulfilmentType::Pickup)[5]);
        $this->assertSame(4, $settings->slotCapacityByWeekday(FulfilmentType::Delivery)[6]);
        $this->assertSame(15, $settings->lastSlotBeforeClosingMinutes(FulfilmentType::Pickup));
        $this->assertSame(45, $settings->lastSlotBeforeClosingMinutes(FulfilmentType::Delivery));
    }

    public function test_several_holidays_can_be_planned_ahead(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.holidays', [
                'b' => ['starts_on' => '2027-07-20', 'ends_on' => '2027-08-10', 'announce_from' => null, 'message' => ''],
                'a' => ['starts_on' => '2027-01-01', 'ends_on' => '2027-02-03', 'announce_from' => '2026-12-01', 'message' => 'Wij zijn op vakantie.'],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame([
            ['starts_on' => '2027-01-01', 'ends_on' => '2027-02-03', 'announce_from' => '2026-12-01', 'message' => 'Wij zijn op vakantie.'],
            ['starts_on' => '2027-07-20', 'ends_on' => '2027-08-10', 'announce_from' => '2027-07-06', 'message' => null],
        ], app(ShopSettings::class)->holidays());
    }

    public function test_a_holiday_can_not_end_before_it_starts(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.holidays', ['a' => ['starts_on' => '2027-02-03', 'ends_on' => '2027-01-01', 'message' => '']])
            ->call('save')
            ->assertHasFormErrors(['holidays.a.ends_on']);
    }
}
