<?php

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Filament\Pages\KitchenDisplay;
use App\Filament\Pages\KitchenScreen;
use App\Filament\Pages\SlotsPage;
use App\Mail\OrderOutForDelivery;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\TimeSlot;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class KitchenScreenTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2026-12-15 17:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
        $this->actingAs(User::factory()->create(['is_admin' => true]));
    }

    public function test_it_shows_todays_paid_orders_per_slot_with_options_and_notes(): void
    {
        $order = Order::factory()->paid()->inSlot('2026-12-15', '18:30')->create();
        OrderItem::factory()->for($order)->create(['name' => 'Margherita', 'options' => [['group' => 'Size', 'name' => 'Large', 'price' => 300]], 'note' => 'zonder ui']);
        Order::factory()->inSlot('2026-12-15', '18:30')->create(['customer_name' => 'Still paying']);
        Order::factory()->paid()->inSlot('2026-12-16', '18:30')->create(['customer_name' => 'Tomorrow']);

        Livewire::test(KitchenScreen::class)
            ->assertSee('18:30 · '.__('Pickup'))
            ->assertSee('Margherita')
            ->assertSee('Large')
            ->assertSee('zonder ui')
            ->assertDontSee('Still paying')
            ->assertDontSee('Tomorrow');
    }

    public function test_the_buttons_say_what_the_kitchen_does_next_not_the_status(): void
    {
        Order::factory()->paid()->inSlot('2026-12-15', '18:00')->create(['status' => OrderStatus::ReadyForPickup]);
        Order::factory()->paid()->delivery()->inSlot('2026-12-15', '18:30', FulfilmentType::Delivery)->create(['status' => OrderStatus::InKitchen]);

        Livewire::test(KitchenScreen::class)
            ->assertSeeInOrder([OrderStatus::ReadyForPickup->getLabel(), __('Mark as picked up')])
            ->assertSeeInOrder([OrderStatus::InKitchen->getLabel(), __('Hand to the driver')]);
    }

    public function test_the_kitchen_screen_opens_on_its_own_page_without_the_admin_menu(): void
    {
        Order::factory()->paid()->inSlot('2026-12-15', '18:00')->create(['customer_name' => 'Familie Jansen']);

        $this->get(KitchenScreen::getUrl())->assertOk()->assertSee(KitchenDisplay::getUrl())->assertSee('fi-sidebar', false);
        $this->get(KitchenDisplay::getUrl())->assertOk()->assertSee('Familie Jansen')->assertDontSee('fi-sidebar', false);
    }

    public function test_a_new_paid_order_plays_the_sound_once(): void
    {
        Order::factory()->paid()->create();
        $screen = Livewire::test(KitchenScreen::class);

        $screen->call('checkForNewOrders')->assertNotDispatched('kitchen-new-order');

        Order::factory()->paid()->create();
        $screen->call('checkForNewOrders')->assertDispatched('kitchen-new-order', count: 1);
        $screen->call('checkForNewOrders')->assertNotDispatched('kitchen-new-order');
    }

    public function test_the_kitchen_moves_a_delivery_order_on_and_the_guest_gets_an_email(): void
    {
        Mail::fake();
        $order = Order::factory()->paid()->delivery()->create();

        Livewire::test(KitchenScreen::class)->call('advance', $order->id)->call('advance', $order->id);

        $this->assertSame(OrderStatus::OutForDelivery, $order->fresh()->status);
        Mail::assertQueued(OrderOutForDelivery::class);
    }

    public function test_the_owner_lowers_the_maximum_and_closes_a_slot(): void
    {
        Livewire::test(SlotsPage::class)
            ->set('date', '2026-12-15')
            ->set('capacities.18:00', 1)
            ->call('saveCapacity', '18:00')
            ->call('toggleClosed', '18:15');

        $this->assertSame(1, TimeSlot::query()->where('time', '18:00')->sole()->capacity_override);
        $this->assertTrue(TimeSlot::query()->where('time', '18:15')->where('type', FulfilmentType::Pickup)->sole()->is_closed);
    }
}
