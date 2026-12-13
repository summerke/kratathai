<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\User;
use App\Services\Cart;
use App\Services\MolliePaymentService;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery\MockInterface;
use Tests\TestCase;

class GuestPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_menu_shows_active_dishes_only(): void
    {
        $pizza = Category::factory()->create(['name' => 'Pizza']);
        Dish::factory()->for($pizza)->create(['name' => 'Margherita', 'price' => 1150]);
        Dish::factory()->for($pizza)->create(['name' => 'Old recipe', 'is_active' => false]);
        Dish::factory()->for($pizza)->soldOutToday()->create(['name' => 'Calzone']);

        $this->get(route('menu'))
            ->assertOk()
            ->assertSee('Margherita')
            ->assertSee(Money::format(1150))
            ->assertSee('Calzone')
            ->assertSee(__('Sold out today'))
            ->assertDontSee('Old recipe');
    }

    public function test_the_order_page_shows_the_slot_and_dishes_of_a_paid_order(): void
    {
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldNotReceive('fetchStatus'));
        $order = Order::factory()->paid()->inSlot('2026-12-15', '18:30')->create();
        OrderItem::factory()->for($order)->create(['name' => 'Margherita']);

        $this->get($order->trackingUrl())
            ->assertOk()
            ->assertSee('18:30')
            ->assertSee('Margherita');
    }

    public function test_the_order_page_hides_the_status_when_the_owner_switched_it_off(): void
    {
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldNotReceive('fetchStatus'));
        $order = Order::factory()->paid()->inSlot('2026-12-15', '18:30')->create(['status' => OrderStatus::InKitchen]);

        $this->get($order->trackingUrl())->assertOk()->assertSee(OrderStatus::InKitchen->getLabel());

        Setting::put('show_order_status', false);

        $this->get($order->trackingUrl())
            ->assertOk()
            ->assertSee('18:30')
            ->assertDontSee(OrderStatus::InKitchen->getLabel())
            ->assertDontSee(OrderStatus::ReadyForPickup->getLabel())
            ->assertDontSee('wire:poll.15s', false);
    }

    public function test_a_guest_follows_the_order_through_the_signed_link_until_a_day_after_the_slot(): void
    {
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldNotReceive('fetchStatus'));
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        $order = Order::factory()->paid()->inSlot('2026-12-15', '18:30')->create();
        OrderItem::factory()->for($order)->create(['name' => 'Pad Thai']);
        $link = $order->trackingUrl();

        $this->get(route('orders.show', $order))->assertOk()->assertSee(__('This link has expired'))->assertDontSee('Pad Thai');
        $this->get($link.'x')->assertOk()->assertDontSee('Pad Thai');
        $this->get($link)->assertOk()->assertSee('Pad Thai');

        $this->travelTo(CarbonImmutable::parse('2026-12-16 18:29'));
        $this->get($link)->assertOk()->assertSee('Pad Thai');

        $this->travelTo(CarbonImmutable::parse('2026-12-16 18:31'));
        $this->get($link)->assertOk()->assertSee(__('This link has expired'))->assertDontSee('Pad Thai');
    }

    public function test_the_account_holder_and_an_admin_see_the_order_without_a_link(): void
    {
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldNotReceive('fetchStatus'));
        $owner = User::factory()->create();
        $order = Order::factory()->paid()->for($owner)->create();
        OrderItem::factory()->for($order)->create(['name' => 'Pad Thai']);

        $this->actingAs($owner)->get(route('orders.show', $order))->assertSee('Pad Thai');
        $this->actingAs(User::factory()->create())->get(route('orders.show', $order))->assertDontSee('Pad Thai');
        $this->actingAs(User::factory()->create(['is_admin' => true]))->get(route('orders.show', $order))->assertSee('Pad Thai');
    }

    public function test_without_delivery_the_menu_and_cart_only_speak_of_pickup(): void
    {
        Setting::put('delivery_enabled', false);
        app(Cart::class)->add(Dish::factory()->create());

        foreach ([route('menu'), route('cart')] as $page) {
            $html = $this->get($page)->assertOk()->getContent();

            $this->assertStringNotContainsStringIgnoringCase('bezorg', strip_tags($html), $page);
        }

        $this->get(route('cart'))->assertSee(__('Pickup'))->assertDontSee(__('Pickup or delivery?'));

        Setting::put('pickup_same_day_order_deadline', '17:00');
        $this->get(route('cart'))->assertSee(__('Order before :time to pick up today.', ['time' => '17:00']));
    }

    public function test_with_delivery_the_guest_chooses_between_pickup_and_delivery(): void
    {
        Setting::put('delivery_enabled', true);
        app(Cart::class)->add(Dish::factory()->create());

        $this->get(route('cart'))->assertOk()->assertSee(__('Pickup or delivery?'));
    }

    public function test_the_cart_page_and_admin_login_load(): void
    {
        $this->get(route('cart'))->assertOk();
        $this->get('/admin/login')->assertOk();
    }
}
