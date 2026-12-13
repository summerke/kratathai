<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Category;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Services\MolliePaymentService;
use App\Support\Money;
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

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('18:30')
            ->assertSee('Margherita');
    }

    public function test_the_order_page_hides_the_status_when_the_owner_switched_it_off(): void
    {
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldNotReceive('fetchStatus'));
        $order = Order::factory()->paid()->inSlot('2026-12-15', '18:30')->create(['status' => OrderStatus::InKitchen]);

        $this->get(route('orders.show', $order))->assertOk()->assertSee(OrderStatus::InKitchen->getLabel());

        Setting::put('show_order_status', false);

        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('18:30')
            ->assertDontSee(OrderStatus::InKitchen->getLabel())
            ->assertDontSee(OrderStatus::ReadyForPickup->getLabel())
            ->assertDontSee('wire:poll.15s', false);
    }

    public function test_the_cart_page_and_admin_login_load(): void
    {
        $this->get(route('cart'))->assertOk();
        $this->get('/admin/login')->assertOk();
    }
}
