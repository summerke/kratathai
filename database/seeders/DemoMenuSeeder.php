<?php

namespace Database\Seeders;

use App\Enums\Allergen;
use App\Enums\AnnouncementDisplay;
use App\Enums\AnnouncementType;
use App\Enums\DishLabel;
use App\Models\Announcement;
use App\Models\Category;
use App\Models\Dish;
use App\Models\OptionGroup;
use App\Services\ShopSettings;
use Illuminate\Database\Seeder;

/**
 * The order menu of Krata Thai, with the dishes and pickup prices of kratathai.nl, for local development and the
 * demo site. Photos link to the current website. Does nothing when there is a menu already, so running it twice
 * (or on a site with a real menu) changes nothing.
 *
 * The allergens only follow from the ingredients named in the descriptions: the restaurant must check them.
 *
 * Run on the demo site with: php artisan db:seed --class=DemoMenuSeeder --force
 */
class DemoMenuSeeder extends Seeder
{
    private const string PHOTOS = 'https://www.kratathai.nl/wp-content/uploads/';

    public function run(ShopSettings $settings): void
    {
        if (Dish::withTrashed()->exists() || Category::query()->exists()) {
            $this->command?->warn('There is a menu already; demo menu skipped.');

            return;
        }

        $settings->update([
            'shop_name' => 'Krata Thai',
            'shop_tagline' => 'Thais eten in hartje Deurne. Johan en Wanida ontvangen u graag!',
            'address' => "Molenstraat 6\n5751 LD Deurne",
            'contact_phone' => '06-36459116',
            'contact_email' => 'info@kratathai.nl',
            'menu_card_intro' => 'Let op: de vermelde prijzen gelden uitsluitend voor afhalen.',
            'opening_hours' => [
                ['day' => 1, 'is_open' => false, 'opens' => null, 'closes' => null],
                ['day' => 2, 'is_open' => false, 'opens' => null, 'closes' => null],
                ['day' => 3, 'is_open' => true, 'opens' => '16:00', 'closes' => '22:00'],
                ['day' => 4, 'is_open' => true, 'opens' => '16:00', 'closes' => '22:00'],
                ['day' => 5, 'is_open' => true, 'opens' => '16:00', 'closes' => '22:30'],
                ['day' => 6, 'is_open' => true, 'opens' => '16:00', 'closes' => '22:30'],
                ['day' => 7, 'is_open' => true, 'opens' => '16:00', 'closes' => '22:30'],
            ],
            'pickup_enabled' => true,
            'pickup_cash_enabled' => true,
            'pickup_card_enabled' => true,
            'delivery_card_enabled' => true,
            'delivery_enabled' => false,
            'pickup_slot_minutes' => 15,
            'pickup_slot_capacity' => 5,
            'preparation_minutes' => 30,
            'last_slot_before_closing_minutes' => 15,
            'delivery_last_slot_before_closing_minutes' => 30,
            'order_days_ahead' => 2,
            'tips_enabled' => true,
        ]);

        $starters = $this->category('Voorgerechten');
        $soups = $this->category('Maaltijdsoepen');
        $salads = $this->category('Salades');
        $chicken = $this->category('Kipgerechten', 'Met fijn gesneden, gebakken kipfilet.');
        $beef = $this->category('Ossenhaas & rundvlees');
        $pork = $this->category('Varkenshaas');
        $prawns = $this->category('Garnalen');
        $vegetarian = $this->category('Vegetarisch');
        $sides = $this->category('Bijgerechten');
        $streetfood = $this->category('Thaise wok to go', 'Stel je eigen streetfood samen: kies je noedels, vlees of garnalen, groenten en saus.');

        $spicy = [DishLabel::Spicy];
        $veggie = [DishLabel::Vegetarian];
        $veggieSpicy = [DishLabel::Vegetarian, DishLabel::Spicy];
        $satay = [Allergen::Peanuts, Allergen::Soy];

        $this->dish($starters, 'V1 Kiauw Thod (8 stuks)', 'Gebakken deegjes gevuld met gekruid gemengd gehakt.', 700, [], [Allergen::Gluten]);
        $this->dish($starters, 'V2 Saté Kai (4 stuks)', 'Stokjes kipsaté met zelfgemaakte satésaus.', 750, [], $satay);
        $this->dish($starters, 'V3 Saté Kung (3 stuks)', 'Stokjes garnalen met zelfgemaakte satésaus.', 850, [], [Allergen::Crustaceans, ...$satay]);
        $this->dish($starters, 'V4 Saté Mhoe (4 stuks)', 'Stokjes varkenssaté met zelfgemaakte satésaus.', 800, [], $satay);
        $this->dish($starters, 'V5 Po Phia Thod (8 stuks)', 'Loempia gevuld met diverse groenten en Thais gekruid gemengd gehakt; ook vegetarisch te krijgen (zet het in de opmerking).', 700, [], [Allergen::Gluten]);
        $this->dish($starters, 'V6 Gyoza (3 stuks)', 'Gebakken deegstukken met varkensvlees en groenten.', 400, [], [Allergen::Gluten]);
        $this->dish($starters, 'V7 Ebi Furai (3 stuks)', 'Gefrituurde garnalen.', 500, [], [Allergen::Crustaceans, Allergen::Gluten]);
        $this->dish($starters, 'V8 Ebi Korokke (3 stuks)', 'Garnalen verpakt in een krokant deegstuk.', 490, [], [Allergen::Crustaceans, Allergen::Gluten]);

        $this->dish($soups, 'S1 Tom Yam Koeng (pikant)', 'Pikant gekruide bouillon met citroen, Thaise kruiden, champignons en garnalen.', 2250, $spicy, [Allergen::Crustaceans], points: 2);
        $this->dish($soups, 'S2 Tom Yam Kai (pikant)', 'Pikant gekruide bouillon met citroen, Thaise kruiden, champignons en kip.', 1850, $spicy, [], points: 2);
        $this->dish($soups, 'S3 Tom Kha Kai (licht pikant)', 'Thaise kippensoep met citroen, kokosmelk, champignons en peper.', 1850, [], [], points: 2);
        $this->dish($soups, 'S4 Tom Kha Koeng (licht pikant)', 'Pikant gekruide bouillon met citroen, kokosmelk, champignons en garnalen.', 2250, [], [Allergen::Crustaceans], points: 2);

        $this->dish($salads, 'SA1 Yam Neua (pikant)', 'Pittige Thaise biefstuksalade.', 1850, $spicy, [], points: 2);
        $this->dish($salads, 'SA2 Wakame Sarada', 'Zeewiersalade.', 550, $veggie, [Allergen::Sesame]);
        $this->dish($salads, 'SA3 Kani Sarada', 'Krabsticksalade.', 550, [], [Allergen::Fish, Allergen::Crustaceans]);
        $this->dish($salads, 'SA4 Laap Nua (pikant)', 'Gehakte biefstuk, Thaise kruiden, uien, lente-ui en munt.', 1850, $spicy, [], points: 2);

        $this->dish($chicken, 'HK1 Kaeng Kary Kai (mild)', 'Kipfilet in kokosmelk met gele currypasta, aardappel en uien.', 2050, [], [], points: 2, photo: '2026/06/WhatsApp-Image-2026-06-03-at-7.09.51-PM.jpeg');
        $this->dish($chicken, 'HK2 Panaeng Kai (pikant)', 'Kipfilet in zoete rode panaeng-currypasta met kokosmelk en sugarsnaps.', 2050, $spicy, [], points: 2);
        $this->dish($chicken, 'HK3 Kaeng Khiao Wan Kai (pikant)', 'Kipfilet in zoete groene currypasta met sugarsnaps, cashewnoten en champignons.', 2050, $spicy, [Allergen::Nuts], points: 2, photo: '2019/07/IMG_9596.png');
        $this->dish($chicken, 'HK4 Phad Med Ma Muang Kai (licht pikant)', 'Kipfilet in zoete bruine currypasta met sugarsnaps, uien, paprika, cashewnoten en champignons.', 2050, [], [Allergen::Nuts], points: 2, photo: '2026/05/WhatsApp-Image-2026-05-10-at-7.53.02-PM.jpeg');
        $this->dish($chicken, 'HK5 Massaman Kai (licht pikant)', 'Gesneden kipfilet in rode currypasta, aardappel, ui, cashewnoten en kokosmelk.', 2050, [], [Allergen::Nuts], points: 2, photo: '2026/06/WhatsApp-Image-2026-06-03-at-7.09.50-PM.jpeg');
        $this->dish($chicken, 'HK6 Phad Thai Kai (licht pikant)', 'Gebakken rijstnoedels, saus, ei, kip, tofu, taugé en lente-ui.', 2050, [], [Allergen::Eggs, Allergen::Soy], points: 2);

        $this->dish($beef, 'HR1 Neua Phad Nam Man Hoi (mild, geen chili)', 'Gebakken ossenhaas, gemengde groenten en oestersaus.', 2150, [], [Allergen::Molluscs], points: 2, photo: '2026/06/WhatsApp-Image-2026-06-03-at-7.09.49-PM-1.jpeg');
        $this->dish($beef, 'HR2 Neua Yang Kratiam Prik Thai (mild)', 'Ossenhaas van de bakplaat, met knoflook, witte peper en diverse groenten.', 2150, [], [], points: 2);
        $this->dish($beef, 'HR3 Neua Phad Phed (pikant)', 'Gebakken ossenhaas in rode currypasta.', 2150, $spicy, [], points: 2, photo: '2026/05/WhatsApp-Image-2026-05-10-at-7.53.02-PM-1.jpeg');
        $this->dish($beef, 'HR4 Neua Phad Bai Kra Phauw (extra pikant)', 'Gebakken ossenhaas met verse knoflook, diverse groenten en verse basilicum.', 2150, $spicy, [], points: 2);
        $this->dish($beef, 'HR5 Panaeng Neua (pikant)', 'Ossenhaas in Thaise rode kruidenpasta, peteh-bonen en kokosmelk.', 2150, $spicy, [], points: 2, photo: '2019/07/beef-2.png');
        $this->dish($beef, 'HR6 Kaeng Khiao Wan Neua (mild)', 'Ossenhaas in Thaise groene kruidenpasta, kokosmelk en sugarsnaps.', 2150, [], [], points: 2, photo: '2019/07/IMG_9600.png');

        $this->dish($pork, 'HV1 Mhoe Phad Prieuw Waanh (mild, geen chili)', 'Gebakken varkenshaas met zoetzure saus, ananas en diverse groenten.', 2050, [], [], points: 2, photo: '2019/07/pork.png');
        $this->dish($pork, 'HV2 Mhoe Yang Kratiam Prik Thai (mild)', 'Varkenshaas met knoflook, cashewnoten, witte en zwarte peper.', 2050, [], [Allergen::Nuts], points: 2);
        $this->dish($pork, 'HV3 Mhoe Phad Phed (pikant)', 'Varkenshaas met rode currypasta en diverse groenten.', 2050, $spicy, [], points: 2, photo: '2019/07/pork-2.png');
        $this->dish($pork, 'HV4 Khaeng Khiao Wan Mhoe (pikant)', 'Varkenshaas in Thaise groene kruidenpasta, kokosmelk en sugarsnaps.', 2050, $spicy, [], points: 2);

        $this->dish($prawns, 'HZ1 Kaeng Khiao Wan Koeng (pikant)', 'Garnalen in groene curry, sugarsnaps en kokosmelk.', 2450, $spicy, [Allergen::Crustaceans], points: 2);
        $this->dish($prawns, 'HZ2 Koeng Prieuw Waanh (mild, geen chili)', 'Gebakken garnalen met zoetzure saus en ananas, paprika, uien, tomaten en komkommer.', 2450, [], [Allergen::Crustaceans], points: 2, photo: '2026/05/WhatsApp-Image-2026-05-10-at-7.53.03-PM-1.jpeg');
        $this->dish($prawns, 'HZ3 Panaeng Koeng (mild)', 'Gebakken garnalen, rode kruidenpasta, kokosmelk en Thaise peteh-bonen.', 2450, [], [Allergen::Crustaceans], points: 2);
        $this->dish($prawns, 'HZ4 Koeng Phad Phong Kari (mild)', 'Gebakken garnalen met gele curry, ei, uien, broccoli en paprika.', 2450, [], [Allergen::Crustaceans, Allergen::Eggs], points: 2, photo: '2026/05/WhatsApp-Image-2026-05-10-at-7.53.03-PM.jpeg');
        $this->dish($prawns, 'HZ5 Koeng Phad Sataw (pikant)', 'Gebakken garnalen met chili en peteh-bonen.', 2450, $spicy, [Allergen::Crustaceans], points: 2);
        $this->dish($prawns, 'HZ6 Koeng Phad Phad (mild)', 'Gebakken garnalen, broccoli, champignons, sugarsnaps, paprika, uien en lente-uien.', 2450, [], [Allergen::Crustaceans], points: 2, photo: '2019/07/IMG_9597.png');
        $this->dish($prawns, 'HZ7 Phad Thai Koeng (mild)', 'Gebakken rijstnoedels, ei, garnalen, tofu, taugé en lente-ui.', 2450, [], [Allergen::Crustaceans, Allergen::Eggs, Allergen::Soy], points: 2);

        $this->dish($vegetarian, 'VEG1 Phad Pak Namman Hoi (mild)', 'Gemengde groenten: champignons, broccoli, ui, paprika en sugarsnaps.', 1900, $veggie, [], points: 2);
        $this->dish($vegetarian, 'VEG2 Phad Med Mamuang Tauhoe (licht pikant)', 'Gebakken tofu met champignons, broccoli, uien, paprika, sugarsnaps en cashewnoten.', 1900, $veggie, [Allergen::Soy, Allergen::Nuts], points: 2);
        $this->dish($vegetarian, 'VEG3 Phad Pak Tauhoe (mild)', 'Gebakken tofu met knoflook, imitatiegarnalen, champignons, broccoli, uien, paprika, sugarsnaps en cashewnoten in Thaise sojasaus.', 1900, $veggie, [Allergen::Soy, Allergen::Nuts, Allergen::Gluten], points: 2);
        $this->dish($vegetarian, 'VEG4 Pad Woen Sen (mild)', 'Glasnoedels, champignons, broccoli, ui, lente-ui, imitatiegarnalen en gebakken tofu in Thaise sojasaus.', 1900, $veggie, [Allergen::Soy, Allergen::Gluten], points: 2);
        $this->dish($vegetarian, 'VEG5 Kiauw Wan Mhoe (pikant)', 'Sugarsnaps, groene kruidenpasta en imitatievarkensvlees in kokosmelk.', 1900, $veggieSpicy, [Allergen::Soy], points: 2);

        $this->dish($sides, 'BG1 Khao Pad Koeng', 'Gebakken rijst, tomaat, ui, ei en garnalen.', 1350, [], [Allergen::Crustaceans, Allergen::Eggs], points: 2);
        $this->dish($sides, 'BG2 Khao Pad Moe', 'Gebakken rijst, tomaat, ui, ei en varkensvlees.', 1150, [], [Allergen::Eggs], points: 2);

        $noodles = $this->group('Noedels', 1, 1, [
            ['Dunne rijstnoedels', 0], ['Eiernoedels', 0, [Allergen::Gluten, Allergen::Eggs]],
            ['Platte eiernoedels', 0, [Allergen::Gluten, Allergen::Eggs]], ['Udon-noedels', 0, [Allergen::Gluten]],
        ], 'wok noedels');
        $protein = $this->group('Vlees of garnalen', 1, 1, [['Kip', 0], ['Varkensvlees', 0], ['Beef', 0], ['Garnalen', 0, [Allergen::Crustaceans]], ['Tofu (vegetarisch)', 0, [Allergen::Soy]]], 'wok vlees');
        $vegetables = $this->group('Groenten', 0, 3, [['Broccoli', 0], ['Champignons', 0], ['Paprika', 0], ['Lente-uitjes', 0], ['Peulvruchten', 0]], 'wok groenten');
        $sauce = $this->group('Saus', 1, 1, [
            ['Bangkok (curry en kokosmelk)', 0], ['Isaan (chilipasta en cashewnoot)', 0, [Allergen::Nuts]],
            ['Krabi (groene curry)', 0], ['Chiang Mai (sojasaus en sesamzaad)', 0, [Allergen::Soy, Allergen::Gluten, Allergen::Sesame]],
        ], 'wok saus');
        $extras = $this->group('Extra', 0, null, [
            ['Extra garnalen', 220, [Allergen::Crustaceans]], ['Extra kip', 210], ['Extra varkensvlees', 250], ['Extra beef', 270],
            ['Extra tofu', 100, [Allergen::Soy]], ['Extra peulvruchten', 150], ['Extra lente-uitjes', 100], ['Extra paprika', 120],
            ['Extra champignons', 120], ['Extra broccoli', 100],
        ], 'wok extra');

        $this->dish($streetfood, 'Thaise wok to go', 'Vers uit de wok, bereid met soja-olie. Kies je noedels, vlees of garnalen, tot drie groenten en je favoriete saus.', 800, [DishLabel::New], [Allergen::Soy], [$noodles, $protein, $vegetables, $sauce, $extras]);

        Announcement::create([
            'title' => 'Nieuw: online bestellen en een tafel reserveren!',
            'body' => 'Uw bestelling staat binnen ongeveer 30 minuten voor u klaar.',
            'type' => AnnouncementType::Success,
            'is_active' => true,
            'is_dismissible' => true,
        ]);

        Announcement::create([
            'title' => 'Vakantie',
            'body' => "Krata Thai is van 1 januari t/m 3 februari 2027 gesloten.\nWij zijn weer open op 4 februari 2027.\n\nTot dan!\nKrata Thai team",
            'type' => AnnouncementType::Info,
            'display' => AnnouncementDisplay::Popup,
            'is_active' => true,
            'ends_at' => '2027-02-04 00:00:00',
        ]);

        $this->call(MenuCardSeeder::class);
    }

    /**
     * @param  list<array{0: string, 1: int, 2?: list<Allergen>}>  $options
     */
    private function group(string $name, int $min, ?int $max, array $options, ?string $internalName = null): OptionGroup
    {
        $group = OptionGroup::create(['name' => $name, 'internal_name' => $internalName, 'min_choices' => $min, 'max_choices' => $max]);

        foreach ($options as $index => $option) {
            $group->options()->create(['name' => $option[0], 'price' => $option[1], 'allergens' => $option[2] ?? [], 'sort_order' => $index]);
        }

        return $group;
    }

    private function category(string $name, ?string $description = null, ?string $from = null, ?string $until = null): Category
    {
        return Category::create([
            'name' => $name,
            'slug' => str($name)->slug()->toString(),
            'description' => $description,
            'available_from' => $from,
            'available_until' => $until,
            'sort_order' => Category::query()->count() + 1,
        ]);
    }

    /**
     * @param  list<DishLabel>  $labels
     * @param  list<Allergen>  $allergens
     * @param  list<OptionGroup>  $groups
     * @param  list<string>  $ingredients  Ingredients the guest can leave out.
     * @param  string|null  $photo  Path under the uploads of kratathai.nl.
     */
    private function dish(Category $category, string $name, ?string $description, int $price, array $labels, array $allergens, array $groups = [], int $vatRate = 9, bool $allowsNote = true, int $points = 1, array $ingredients = [], ?string $photo = null): Dish
    {
        $dish = Dish::create([
            'category_id' => $category->id,
            'name' => $name,
            'description' => $description,
            'image_path' => $photo !== null ? self::PHOTOS.$photo : null,
            'price' => $price,
            'vat_rate' => $vatRate,
            'labels' => $labels,
            'allergens' => $allergens,
            'allows_note' => $allowsNote,
            'kitchen_points' => $points,
            'sort_order' => Dish::query()->where('category_id', $category->id)->count(),
        ]);

        foreach ($ingredients as $index => $ingredient) {
            $dish->ingredients()->create(['name' => $ingredient, 'sort_order' => $index]);
        }

        $dish->optionGroups()->attach(collect($groups)->values()->mapWithKeys(fn (OptionGroup $group, int $index): array => [$group->id => ['sort_order' => $index]])->all());

        return $dish;
    }
}
