<?php

namespace Tests\Feature;

use App\Enums\Allergen;
use App\Livewire\MenuPage;
use App\Models\Dish;
use App\Models\Option;
use App\Models\OptionGroup;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OptionAllergensTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_dialog_adds_the_allergens_of_the_chosen_sauce(): void
    {
        $fries = Dish::factory()->create(['name' => 'Friet', 'allergens' => []]);
        $sauce = OptionGroup::factory()->create(['name' => 'Saus', 'min_choices' => 0, 'max_choices' => 2]);
        $mayo = Option::factory()->for($sauce, 'group')->create(['name' => 'Mayonaise', 'allergens' => [Allergen::Eggs, Allergen::Mustard]]);
        $satay = Option::factory()->for($sauce, 'group')->create(['name' => 'Satésaus', 'allergens' => [Allergen::Peanuts, Allergen::Soy]]);
        $fries->optionGroups()->attach($sauce);

        $dialog = Livewire::test(MenuPage::class)->call('openDish', $fries->id);
        $this->assertSame([], $dialog->instance()->dishAllergens->all());
        $dialog->assertSee(__('Contains :allergens', ['allergens' => mb_strtolower(Allergen::Eggs->getLabel().', '.Allergen::Mustard->getLabel())]));

        $dialog->set("selection.{$sauce->id}", [$mayo->id, $satay->id]);

        // Ordered as on the EU list, each once.
        $this->assertSame([Allergen::Eggs, Allergen::Peanuts, Allergen::Soy, Allergen::Mustard], $dialog->instance()->dishAllergens->all());
    }

    public function test_dish_and_option_allergens_are_merged_without_doubles(): void
    {
        $burger = Dish::factory()->make(['allergens' => [Allergen::Gluten, Allergen::Milk]]);
        $cheese = Option::factory()->make(['allergens' => [Allergen::Milk]]);
        $onion = Option::factory()->make(['allergens' => [Allergen::Gluten]]);
        $bacon = Option::factory()->make(['allergens' => null]);

        $this->assertSame([Allergen::Gluten, Allergen::Milk], $burger->allergensWith([$cheese, $onion, $bacon])->all());
    }

    public function test_the_owner_sets_allergens_per_option_in_the_admin(): void
    {
        $group = OptionGroup::factory()->create();
        Option::factory()->for($group, 'group')->create(['allergens' => [Allergen::Eggs]]);
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->get("/admin/option-groups/{$group->id}/edit")->assertOk()->assertSee(__('Allergens of this option'));
    }
}
