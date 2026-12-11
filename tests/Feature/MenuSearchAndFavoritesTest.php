<?php

namespace Tests\Feature;

use App\Livewire\MenuPage;
use App\Models\Category;
use App\Models\Dish;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MenuSearchAndFavoritesTest extends TestCase
{
    use RefreshDatabase;

    public function test_searching_finds_dishes_by_name_description_and_category(): void
    {
        $snacks = Category::factory()->create(['name' => 'Snacks']);
        $burgers = Category::factory()->create(['name' => 'Burgers']);
        Dish::factory()->for($snacks)->create(['name' => 'Kroket', 'description' => 'Rundvlees']);
        Dish::factory()->for($snacks)->create(['name' => 'Vegakroket', 'description' => 'Met paddenstoelen']);
        Dish::factory()->for($burgers)->create(['name' => 'Cheeseburger', 'description' => 'Dubbel cheddar']);

        Livewire::test(MenuPage::class)
            ->set('search', 'kroket')
            ->assertSee('Vegakroket')
            ->assertSee('Rundvlees')
            ->assertDontSee('Cheeseburger')
            ->set('search', 'paddenstoel')
            ->assertSee('Vegakroket')
            ->assertDontSee('Rundvlees')
            ->set('search', 'burgers')
            ->assertSee('Cheeseburger')
            ->set('search', 'pizza')
            ->assertSee(__('Nothing found for ":search"', ['search' => 'pizza']));
    }

    public function test_a_search_with_wildcards_is_taken_literally(): void
    {
        Dish::factory()->create(['name' => 'Kroket']);

        Livewire::test(MenuPage::class)->set('search', '%')->assertDontSee('Kroket');
    }

    public function test_guests_log_in_before_saving_a_favourite(): void
    {
        $dish = Dish::factory()->create();

        Livewire::test(MenuPage::class)->call('toggleFavorite', $dish->id)->assertRedirect(route('login'));
    }

    public function test_favourites_lead_the_menu_and_can_be_removed(): void
    {
        $user = User::factory()->create();
        $snacks = Category::factory()->create(['name' => 'Snacks', 'sort_order' => 1]);
        $drinks = Category::factory()->create(['name' => 'Drinks', 'sort_order' => 2]);
        Dish::factory()->for($snacks)->create(['name' => 'Kroket']);
        $cola = Dish::factory()->for($drinks)->create(['name' => 'Cola']);
        $this->actingAs($user);

        Livewire::test(MenuPage::class)
            ->call('toggleFavorite', $cola->id)
            ->assertSeeInOrder([__('Your favourites'), 'Cola', 'Snacks', 'Kroket', 'Drinks', 'Cola']);

        $this->assertSame([$cola->id], $user->favoriteDishes()->pluck('dishes.id')->all());

        Livewire::test(MenuPage::class)->call('toggleFavorite', $cola->id)->assertDontSee(__('Your favourites'));
        $this->assertSame(0, $user->favoriteDishes()->count());
    }
}
