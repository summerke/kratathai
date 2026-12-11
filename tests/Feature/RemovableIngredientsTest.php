<?php

namespace Tests\Feature;

use App\Exceptions\ShopException;
use App\Filament\Pages\KitchenScreen;
use App\Livewire\MenuPage;
use App\Mcp\Servers\RestaurantServer;
use App\Mcp\Tools\SaveDish;
use App\Models\Dish;
use App\Models\DishIngredient;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Services\Cart;
use App\Services\CheckoutService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RemovableIngredientsTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_leaves_an_ingredient_of_the_dish_out_and_the_kitchen_sees_it(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
        $burger = Dish::factory()->create(['name' => 'Hamburger', 'price' => 495]);
        $lettuce = $burger->ingredients()->create(['name' => 'Sla']);
        $burger->ingredients()->create(['name' => 'Tomaat']);

        Livewire::test(MenuPage::class)
            ->call('openDish', $burger->id)
            ->assertSee(DishIngredient::removalLabel('Sla'))
            ->set('without', [$lettuce->id])
            ->call('addToCart')
            ->assertHasNoErrors();

        app(Cart::class)->choosePickup();
        $order = app(CheckoutService::class)->placeOrder(['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'], '2026-12-15', '18:00');
        $item = $order->items()->sole();

        $this->assertSame(['Sla'], $item->removed_ingredients);
        $this->assertSame(DishIngredient::removalLabel('Sla'), $item->removedIngredientsLabel());
        $this->assertSame(495, $item->unit_price);

        $order->update(['status' => 'paid', 'payment_status' => 'paid']);
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(KitchenScreen::class)->assertSeeHtml('<span class="ks-removed">'.e(DishIngredient::removalLabel('Sla')).'</span>');
    }

    public function test_a_dish_without_ingredients_offers_nothing_to_leave_out(): void
    {
        $fries = Dish::factory()->create(['name' => 'Friet']);
        Dish::factory()->create(['name' => 'Hamburger'])->ingredients()->create(['name' => 'Sla']);

        Livewire::test(MenuPage::class)
            ->call('openDish', $fries->id)
            ->assertDontSee(__('Leave out'))
            ->assertDontSee(DishIngredient::removalLabel('Sla'));
    }

    public function test_an_ingredient_of_another_dish_can_not_be_left_out(): void
    {
        $fries = Dish::factory()->create(['name' => 'Friet']);
        $lettuce = Dish::factory()->create(['name' => 'Hamburger'])->ingredients()->create(['name' => 'Sla']);

        $this->expectException(ShopException::class);

        app(Cart::class)->add($fries, removedIngredientIds: [$lettuce->id]);
    }

    public function test_the_same_dish_with_and_without_an_ingredient_are_separate_lines(): void
    {
        $burger = Dish::factory()->create();
        $lettuce = $burger->ingredients()->create(['name' => 'Sla']);

        app(Cart::class)->add($burger);
        app(Cart::class)->add($burger, removedIngredientIds: [$lettuce->id]);

        $this->assertCount(2, app(Cart::class)->lines());
    }

    public function test_save_dish_over_mcp_sets_the_removable_ingredients(): void
    {
        $dish = Dish::factory()->create();
        $dish->ingredients()->create(['name' => 'Oud']);

        RestaurantServer::actingAs(User::factory()->create(['is_admin' => true]))
            ->tool(SaveDish::class, ['dish_id' => $dish->id, 'removable_ingredients' => ['Sla', 'Ui']])
            ->assertOk();

        $this->assertSame(['Sla', 'Ui'], $dish->ingredients()->pluck('name')->all());
    }

    public function test_order_items_without_left_out_ingredients_still_show_their_options(): void
    {
        $item = Order::factory()->create()->items()->create([
            'name' => 'Pizza', 'options' => [['group' => 'Size', 'name' => 'Large', 'price' => 300]],
            'unit_price' => 1500, 'quantity' => 1, 'total' => 1500, 'vat_rate' => 9,
        ]);

        $this->assertSame('Large', $item->optionsLabel());
        $this->assertNull($item->removedIngredientsLabel());
    }
}
