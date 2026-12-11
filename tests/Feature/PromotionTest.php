<?php

namespace Tests\Feature;

use App\Livewire\CheckoutPage;
use App\Livewire\MenuPage;
use App\Mcp\Servers\RestaurantServer;
use App\Mcp\Tools\ManagePromotions;
use App\Models\Dish;
use App\Models\Option;
use App\Models\OptionGroup;
use App\Models\Promotion;
use App\Models\Setting;
use App\Models\User;
use App\Services\Cart;
use App\Services\CheckoutService;
use App\Services\MolliePaymentService;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Mockery\MockInterface;
use Tests\TestCase;

class PromotionTest extends TestCase
{
    use RefreshDatabase;

    private Dish $frikandel;

    protected function setUp(): void
    {
        parent::setUp();

        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
        $this->frikandel = Dish::factory()->create(['name' => 'Frikandel', 'price' => 240]);
        Promotion::factory()->create(['name' => 'Decemberactie', 'starts_on' => '2026-12-01', 'ends_on' => '2026-12-31'])
            ->items()->create(['dish_id' => $this->frikandel->id, 'price' => 100]);
    }

    public function test_the_menu_shows_the_promotion_price_during_the_promotion_only(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));

        Livewire::test(MenuPage::class)
            ->assertSee(__('Promotions'))
            ->assertSee('Decemberactie')
            ->assertSeeInOrder([Money::format(100), Money::format(240)]);

        $this->travelTo(CarbonImmutable::parse('2027-01-02 12:00'));

        Livewire::test(MenuPage::class)
            ->assertDontSee('Decemberactie')
            ->assertDontSee(Money::format(100))
            ->assertSee(Money::format(240));
    }

    public function test_the_price_follows_the_slot_date_not_the_order_date(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-31 12:00'));
        $this->cart()->add($this->frikandel);
        $this->cart()->choosePickup();
        $guest = ['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'];

        $tonight = app(CheckoutService::class)->placeOrder($guest, '2026-12-31', '18:00');
        $newYear = app(CheckoutService::class)->placeOrder($guest, '2027-01-01', '18:00');

        $this->assertSame(100, $tonight->total);
        $this->assertSame('Decemberactie', $tonight->items()->sole()->promotion_name);
        $this->assertSame(240, $newYear->total);
        $this->assertNull($newYear->items()->sole()->promotion_name);
    }

    public function test_chosen_options_are_added_to_the_promotion_price(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        $special = OptionGroup::factory()->create(['name' => 'Bereiding']);
        $option = Option::factory()->for($special, 'group')->create(['name' => 'Speciaal', 'price' => 80]);
        $this->frikandel->optionGroups()->attach($special);

        $this->cart()->add($this->frikandel, [$option->id], quantity: 2);

        $this->assertSame(360, $this->cart()->subtotal());
    }

    public function test_the_lowest_price_of_overlapping_promotions_wins_and_switched_off_ones_do_not_count(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        Promotion::factory()->create(['name' => 'Kerstactie', 'starts_on' => '2026-12-14', 'ends_on' => '2026-12-26'])
            ->items()->create(['dish_id' => $this->frikandel->id, 'price' => 75]);
        Promotion::factory()->create(['name' => 'Uitgezet', 'is_active' => false])
            ->items()->create(['dish_id' => $this->frikandel->id, 'price' => 1]);

        $this->cart()->add($this->frikandel);

        $this->assertSame(75, $this->cart()->subtotal());
        $this->assertSame('Kerstactie', $this->cart()->lines()->sole()->promotionName());
    }

    public function test_checkout_shows_the_prices_of_the_chosen_day(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-31 12:00'));
        $this->cart()->add($this->frikandel);
        $this->cart()->choosePickup();
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldReceive('createPayment')->never());

        Livewire::test(CheckoutPage::class)
            ->assertSet('slotDate', '2026-12-31')
            ->assertSee(__('Pay :amount', ['amount' => Money::format(100)]))
            ->call('chooseDate', '2027-01-01')
            ->assertSee(__('Pay :amount', ['amount' => Money::format(240)]));
    }

    public function test_promotions_are_saved_and_listed_over_mcp(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        $admin = User::factory()->create(['is_admin' => true]);
        $kroket = Dish::factory()->create(['name' => 'Kroket', 'price' => 260]);

        RestaurantServer::actingAs($admin)->tool(ManagePromotions::class, [
            'action' => 'save', 'name' => 'Kroketweek', 'starts_on' => '2027-01-05', 'ends_on' => '2027-01-11',
            'items' => [['dish_id' => $kroket->id, 'price' => 1.5]],
        ])->assertOk()->assertSee('Kroketweek');

        $promotion = Promotion::query()->where('name', 'Kroketweek')->sole();
        $this->assertSame(150, $promotion->items()->sole()->price);

        RestaurantServer::actingAs($admin)->tool(ManagePromotions::class, ['action' => 'save', 'promotion_id' => $promotion->id, 'ends_on' => '2027-01-01'])
            ->assertHasErrors();
        $this->assertSame('2027-01-11', $promotion->fresh()->ends_on->toDateString());

        RestaurantServer::actingAs($admin)->tool(ManagePromotions::class, ['action' => 'list'])->assertOk()->assertSee('Decemberactie')->assertSee('Kroketweek');
    }

    private function cart(): Cart
    {
        return app(Cart::class);
    }
}
