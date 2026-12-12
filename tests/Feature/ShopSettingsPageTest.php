<?php

namespace Tests\Feature;

use App\Filament\Pages\ShopSettingsPage;
use App\Models\Setting;
use App\Models\User;
use App\Services\ShopSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ShopSettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_owner_can_set_a_maximum_per_weekday(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $page = Livewire::test(ShopSettingsPage::class);
        $rows = $page->get('data.slot_capacity_by_weekday');
        $saturdayKey = collect($rows)->search(fn (array $row): bool => (int) $row['day'] === 6);

        $page->set("data.slot_capacity_by_weekday.{$saturdayKey}.pickup", '9')
            ->call('save')
            ->assertHasNoFormErrors();

        $byWeekday = collect(app(ShopSettings::class)->slotCapacityByWeekday())->keyBy('day');
        $this->assertSame(9, $byWeekday[6]['pickup']);
        $this->assertNull($byWeekday[5]['pickup']);
    }

    public function test_saving_with_delivery_off_keeps_the_delivery_maximum_per_weekday(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Setting::put('delivery_enabled', false);
        Setting::put('slot_capacity_by_weekday', [['day' => 6, 'pickup' => 9, 'delivery' => 4]]);

        Livewire::test(ShopSettingsPage::class)
            ->call('save')
            ->assertHasNoFormErrors();

        $saturday = collect(app(ShopSettings::class)->slotCapacityByWeekday())->firstWhere('day', 6);
        $this->assertSame(['day' => 6, 'pickup' => 9, 'delivery' => 4], $saturday);
    }
}
