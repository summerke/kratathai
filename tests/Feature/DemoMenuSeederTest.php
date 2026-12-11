<?php

namespace Tests\Feature;

use App\Enums\Allergen;
use App\Enums\SpiceLevel;
use App\Models\Dish;
use App\Models\MenuCardItem;
use App\Models\Option;
use App\Services\Cart;
use App\Services\ShopSettings;
use Database\Seeders\DemoMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoMenuSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_fills_the_krata_thai_order_menu_and_menu_card(): void
    {
        $this->seed(DemoMenuSeeder::class);

        $wok = Dish::query()->where('name', 'Thaise wok to go')->with('optionGroups.options')->sole();
        $prawns = Option::query()->where('name', 'Extra garnalen')->sole();
        $chiangMai = Option::query()->where('name', 'Chiang Mai (sojasaus en sesamzaad)')->sole();
        $required = $wok->optionGroups->filter(fn ($group) => $group->min_choices === 1)->map(fn ($group) => $group->options->first()->id)->all();
        app(Cart::class)->add($wok, [...array_values(array_diff($required, [$wok->optionGroups->firstWhere('name', 'Saus')->options->first()->id])), $chiangMai->id, $prawns->id]);

        $this->assertSame('Krata Thai', app(ShopSettings::class)->shopName());
        $this->assertFalse((bool) app(ShopSettings::class)->get('delivery_enabled'));
        $this->assertSame(['Noedels', 'Vlees of garnalen', 'Groenten', 'Saus', 'Extra'], $wok->optionGroups->pluck('name')->all());
        // 8,00 + 2,20 extra prawns
        $this->assertSame(1020, app(Cart::class)->subtotal());
        $this->assertSame(2050, Dish::query()->where('name', 'like', 'HK1 %')->sole()->price);
        $this->assertSame(SpiceLevel::ExtraSpicy, MenuCardItem::query()->where('name', 'Neua Phad Bai Kra Phauw')->sole()->spice_level);
        $this->assertSame('per fles € 22,00', MenuCardItem::query()->where('name', "Hardy's Shiraz Rosé")->sole()->price_note);
        $this->assertContains(Allergen::Crustaceans, $wok->allergensWith([$prawns])->all());
    }

    public function test_it_leaves_an_existing_menu_alone(): void
    {
        Dish::factory()->create(['name' => 'Own dish']);

        $this->seed(DemoMenuSeeder::class);
        $this->seed(DemoMenuSeeder::class);

        $this->assertSame(['Own dish'], Dish::query()->pluck('name')->all());
        $this->assertSame(0, MenuCardItem::query()->count());
    }
}
