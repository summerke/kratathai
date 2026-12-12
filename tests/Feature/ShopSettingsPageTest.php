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
}
