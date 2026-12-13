<?php

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Exceptions\ShopException;
use App\Livewire\CheckoutPage;
use App\Livewire\MenuPage;
use App\Models\Category;
use App\Models\DeliveryZone;
use App\Models\Dish;
use App\Models\Option;
use App\Models\OptionGroup;
use App\Models\Order;
use App\Models\Setting;
use App\Services\Cart;
use App\Services\CheckoutService;
use App\Services\MolliePaymentService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Mockery\MockInterface;
use RuntimeException;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private const string TUESDAY = '2026-12-15';

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse(self::TUESDAY.' 12:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
    }

    public function test_a_dish_with_options_is_ordered_in_a_slot_and_sent_to_mollie(): void
    {
        [$pizza, $size, $large, $sauce, $garlic, $chili] = $this->pizzaWithOptions();
        $this->cart()->choosePickup();

        Livewire::test(MenuPage::class)
            ->call('openDish', $pizza->id)
            ->set("selection.{$size->id}", $large->id)
            ->set("selection.{$sauce->id}", [$garlic->id, $chili->id])
            ->set('note', 'zonder ui')
            ->set('quantity', 2)
            ->assertSet('dishId', $pizza->id)
            ->call('addToCart')
            ->assertHasNoErrors()
            ->assertSet('dishId', null);

        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock
            ->shouldReceive('createPayment')->once()->andReturn('https://www.mollie.com/checkout/test'));

        Livewire::test(CheckoutPage::class)
            ->assertSet('slotDate', self::TUESDAY)
            ->set('slotTime', '18:30')
            ->set('customerName', 'Sam Jansen')
            ->set('customerEmail', 'sam@example.com')
            ->placeOrderAfterFillingIn()
            ->assertHasNoErrors()
            ->assertRedirect('https://www.mollie.com/checkout/test');

        $order = Order::query()->with('items')->sole();
        $item = $order->items->sole();
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(PaymentStatus::Open, $order->payment_status);
        $this->assertSame(FulfilmentType::Pickup, $order->fulfilment_type);
        $this->assertSame(self::TUESDAY, $order->slot_date->toDateString());
        $this->assertSame('18:30', $order->slot_time);
        // 12,00 pizza + 3,00 large + 0,50 garlic + 0,00 chili = 15,50, twice
        $this->assertSame(1550, $item->unit_price);
        $this->assertSame(3100, $order->total);
        $this->assertSame(2, $item->quantity);
        $this->assertSame('Large, Garlic, Chili', $item->optionsLabel());
        $this->assertSame('zonder ui', $item->note);
        $this->assertSame(256, $order->vat_total);
    }

    public function test_checkout_shows_the_free_times_of_the_chosen_day(): void
    {
        Setting::put('pickup_slot_capacity', 1);
        Order::factory()->paid()->inSlot(self::TUESDAY, '18:00')->create();
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->choosePickup();

        Livewire::test(CheckoutPage::class)
            ->assertSeeHtml('value="17:45"')
            ->assertSeeHtml('value="18:15"')
            ->assertDontSeeHtml('value="18:00"');
    }

    public function test_a_required_choice_has_to_be_made(): void
    {
        [$pizza, $size] = $this->pizzaWithOptions();

        Livewire::test(MenuPage::class)
            ->call('openDish', $pizza->id)
            ->set("selection.{$size->id}", null)
            ->call('addToCart')
            ->assertHasErrors('selection');

        $this->assertTrue($this->cart()->isEmpty());
    }

    public function test_more_choices_than_a_group_allows_are_refused(): void
    {
        [$pizza, , , $sauce, $garlic, $chili, $mayo] = $this->pizzaWithOptions();

        $this->expectException(ShopException::class);

        $this->cart()->add($pizza, [$sauce->options->first()->id, $garlic->id, $chili->id, $mayo->id]);
    }

    public function test_delivery_outside_the_zones_is_not_possible(): void
    {
        DeliveryZone::factory()->create(['postal_codes' => '5711-5715']);

        $this->expectExceptionMessage(__('Sorry, we do not deliver to this postal code. You can still pick up your order.'));

        $this->cart()->chooseDelivery('5800 AB');
    }

    public function test_postal_code_ranges_and_full_postal_codes_are_matched(): void
    {
        $zone = DeliveryZone::factory()->create(['postal_codes' => '5711-5713, 5721, 5731AB']);

        $this->assertTrue($zone->covers('5712 xy'));
        $this->assertTrue($zone->covers('5721AA'));
        $this->assertTrue($zone->covers('5731 ab'));
        $this->assertFalse($zone->covers('5731AC'));
        $this->assertFalse($zone->covers('5714AA'));
    }

    public function test_the_minimum_order_of_the_zone_is_enforced_and_delivery_cost_added(): void
    {
        DeliveryZone::factory()->create(['postal_codes' => '5711', 'minimum_order' => 2000, 'delivery_cost' => 250, 'free_delivery_from' => 4000]);
        $dish = Dish::factory()->create(['price' => 1500]);
        $this->cart()->add($dish);
        $this->cart()->chooseDelivery('5711AB');
        $customer = ['customer_name' => 'Sam', 'customer_email' => 'sam@example.com', 'customer_phone' => '0612345678', 'street' => 'Kerkstraat', 'house_number' => '1', 'city' => 'Someren'];

        try {
            app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00');
            $this->fail('An order under the minimum was placed.');
        } catch (ShopException $exception) {
            $this->assertStringContainsString('20,00', $exception->getMessage());
        }

        $this->cart()->add($dish);
        $order = app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00');

        $this->assertSame(3000, $order->subtotal);
        $this->assertSame(250, $order->delivery_cost);
        $this->assertSame(3250, $order->total);
        $this->assertSame('5711AB', $order->postal_code);
        $this->assertSame(FulfilmentType::Delivery, $order->fulfilment_type);
    }

    public function test_phone_and_address_are_required_for_delivery(): void
    {
        DeliveryZone::factory()->create(['postal_codes' => '5711', 'minimum_order' => 0]);
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->chooseDelivery('5711AB');

        Livewire::test(CheckoutPage::class)
            ->set('slotTime', '18:00')
            ->set('customerName', 'Sam')
            ->set('customerEmail', 'sam@example.com')
            ->placeOrderAfterFillingIn()
            ->assertHasErrors(['customerPhone', 'street', 'houseNumber', 'city']);

        $this->assertSame(0, Order::query()->count());
    }

    public function test_a_full_slot_is_refused_at_checkout(): void
    {
        Setting::put('pickup_slot_capacity', 1);
        Order::factory()->paid()->inSlot(self::TUESDAY, '18:00')->create();
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->choosePickup();

        $this->expectExceptionMessage(__('This time slot is no longer available. Please choose another one.'));

        app(CheckoutService::class)->placeOrder(['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'], self::TUESDAY, '18:00');
    }

    public function test_a_pickup_order_for_today_is_refused_after_the_same_day_deadline(): void
    {
        Setting::put('pickup_same_day_order_deadline', '17:00');
        $this->travelTo(CarbonImmutable::parse(self::TUESDAY.' 17:05'));
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->choosePickup();

        $this->expectExceptionMessage(__('This time slot is no longer available. Please choose another one.'));

        app(CheckoutService::class)->placeOrder(['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'], self::TUESDAY, '19:00');
    }

    public function test_checkout_tells_until_when_guests_can_order_for_today(): void
    {
        Setting::put('pickup_same_day_order_deadline', '17:00');
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->choosePickup();

        Livewire::test(CheckoutPage::class)->assertSee(__('You can order for today until :time.', ['time' => '17:00']));
    }

    public function test_a_dish_sold_out_today_can_be_ordered_for_tomorrow_only(): void
    {
        $this->cart()->add(Dish::factory()->soldOutToday()->create(['name' => 'Tiramisu']));
        $this->cart()->choosePickup();
        $customer = ['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'];

        try {
            app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00');
            $this->fail('A sold out dish was ordered for today.');
        } catch (ShopException $exception) {
            $this->assertStringContainsString('Tiramisu', $exception->getMessage());
        }

        $order = app(CheckoutService::class)->placeOrder($customer, '2026-12-16', '18:00');

        $this->assertSame('2026-12-16', $order->slot_date->toDateString());
    }

    public function test_a_daypart_category_is_only_served_in_its_hours(): void
    {
        $lunch = Category::factory()->create(['available_from' => '17:00', 'available_until' => '18:00']);
        $this->cart()->add(Dish::factory()->for($lunch)->create());
        $this->cart()->choosePickup();
        $customer = ['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'];

        $this->assertSame('17:45', app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '17:45')->slot_time);

        $this->expectException(ShopException::class);
        app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00');
    }

    public function test_capacity_counts_kitchen_points_of_the_order_when_switched_on(): void
    {
        Setting::put('capacity_in_points', true);
        Setting::put('pickup_slot_capacity', 5);
        $this->cart()->add(Dish::factory()->create(['kitchen_points' => 2]), quantity: 2);
        $this->cart()->choosePickup();
        $customer = ['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'];

        $this->assertSame(4, app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00')->capacity_weight);

        $this->expectException(ShopException::class);
        app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00');
    }

    public function test_a_tip_is_added_only_when_tips_are_switched_on(): void
    {
        $this->cart()->add(Dish::factory()->create(['price' => 1000]));
        $this->cart()->choosePickup();
        $customer = ['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'];

        $this->assertSame(0, app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00', tip: 200)->tip);

        Setting::put('tips_enabled', true);
        $order = app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:15', tip: 200);

        $this->assertSame(200, $order->tip);
        $this->assertSame(1200, $order->total);
    }

    public function test_a_failing_payment_start_cancels_the_order_and_frees_the_slot(): void
    {
        Setting::put('pickup_slot_capacity', 1);
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->choosePickup();

        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock
            ->shouldReceive('createPayment')->andThrow(new RuntimeException('Mollie down')));

        Livewire::test(CheckoutPage::class)
            ->set('slotTime', '18:00')
            ->set('customerName', 'Sam')
            ->set('customerEmail', 'sam@example.com')
            ->placeOrderAfterFillingIn()
            ->assertDispatched('notify')
            ->assertNoRedirect();

        $this->assertSame(OrderStatus::Cancelled, Order::query()->sole()->status);
        $this->assertSame(1, $this->cart()->count());
        $this->assertSame(0, Order::query()->holdingCapacity()->count());
    }

    public function test_checkout_sends_guests_back_to_the_menu_without_pickup_or_delivery(): void
    {
        $this->cart()->add(Dish::factory()->create());

        Livewire::test(CheckoutPage::class)->assertRedirect(route('menu'));
    }

    private function cart(): Cart
    {
        return app(Cart::class);
    }

    /**
     * Pizza (12,00) with "Size" (exactly 1: Medium, Large +3,00) and "Sauce" (0–2: Garlic +0,50, Chili, Mayo).
     *
     * @return array{Dish, OptionGroup, Option, OptionGroup, Option, Option, Option}
     */
    private function pizzaWithOptions(): array
    {
        $pizza = Dish::factory()->create(['name' => 'Pizza', 'price' => 1200, 'vat_rate' => 9]);
        $size = OptionGroup::factory()->exactlyOne()->create(['name' => 'Size']);
        Option::factory()->for($size, 'group')->create(['name' => 'Medium', 'sort_order' => 1]);
        $large = Option::factory()->for($size, 'group')->create(['name' => 'Large', 'price' => 300, 'sort_order' => 2]);
        $sauce = OptionGroup::factory()->create(['name' => 'Sauce', 'min_choices' => 0, 'max_choices' => 2]);
        $garlic = Option::factory()->for($sauce, 'group')->create(['name' => 'Garlic', 'price' => 50, 'sort_order' => 1]);
        $chili = Option::factory()->for($sauce, 'group')->create(['name' => 'Chili', 'sort_order' => 2]);
        $mayo = Option::factory()->for($sauce, 'group')->create(['name' => 'Mayo', 'sort_order' => 3]);
        $pizza->optionGroups()->attach([$size->id => ['sort_order' => 1], $sauce->id => ['sort_order' => 2]]);

        return [$pizza, $size->load('options'), $large, $sauce->load('options'), $garlic, $chili, $mayo];
    }
}
