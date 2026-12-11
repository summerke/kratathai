<?php

namespace Tests\Feature;

use App\Enums\SpiceLevel;
use App\Models\Category;
use App\Models\Dish;
use App\Models\MenuCardSection;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_home_page_shows_dishes_from_the_order_menu(): void
    {
        Dish::factory()->for(Category::factory())->create(['name' => 'Massaman Kai', 'price' => 2050]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Massaman Kai')
            ->assertSee(Money::format(2050))
            ->assertSee(route('reservations.create'));
    }

    public function test_the_menu_card_shows_visible_sections_and_items_in_order(): void
    {
        $starters = MenuCardSection::create(['name' => 'Voorgerechten', 'sort_order' => 1]);
        $starters->items()->create(['code' => 'V2', 'name' => 'Saté Kai', 'price' => 750, 'sort_order' => 2]);
        $starters->items()->create(['name' => 'Gyoza', 'price' => 400, 'sort_order' => 1, 'spice_level' => SpiceLevel::Spicy]);
        $starters->items()->create(['name' => 'Hidden dish', 'is_active' => false]);
        MenuCardSection::create(['name' => 'Hidden section', 'is_active' => false])->items()->create(['name' => 'Secret']);

        $this->get(route('menu-card'))
            ->assertOk()
            ->assertSeeInOrder(['Voorgerechten', 'Gyoza', SpiceLevel::Spicy->getLabel(), 'V2', 'Saté Kai', Money::format(750)])
            ->assertDontSee('Hidden dish')
            ->assertDontSee('Hidden section');
    }

    public function test_the_catering_and_reservation_pages_load(): void
    {
        $this->get(route('catering'))->assertOk();
        $this->get(route('reservations.create'))->assertOk();
    }
}
