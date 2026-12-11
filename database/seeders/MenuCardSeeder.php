<?php

namespace Database\Seeders;

use App\Enums\SpiceLevel;
use App\Models\MenuCardSection;
use Illuminate\Database\Seeder;

/**
 * The menu card as it is on kratathai.nl/menukaart, for local development and the demo site. Does nothing when
 * there is a menu card already.
 */
class MenuCardSeeder extends Seeder
{
    public function run(): void
    {
        if (MenuCardSection::query()->exists()) {
            $this->command?->warn('There is a menu card already; demo menu card skipped.');

            return;
        }

        $mild = SpiceLevel::Mild;
        $noChili = SpiceLevel::NoChili;
        $light = SpiceLevel::LightlySpicy;
        $spicy = SpiceLevel::Spicy;
        $extra = SpiceLevel::ExtraSpicy;

        // [code, name, price in cents, description, spice level, vegetarian, price note]
        $card = [
            'Voorgerechten' => [
                ['V2', 'Saté Kai (4 stuks)', 750, 'Stokjes kipsaté met zelfgemaakte satésaus.'],
                ['V8', 'Ebi Korokke (3 stuks)', 490, 'Garnalen verpakt in krokant deegstuk.'],
                ['V4', 'Saté Mhoe (4 stuks)', 800, 'Stokjes varkenssaté met zelfgemaakte satésaus.'],
                ['V5', 'Po Phia Thod (8 stuks)', 700, 'Loempia gevuld met diverse groenten en Thais gekruid gemengd gehakt; ook vegetarisch verkrijgbaar.'],
                ['V6', 'Gyoza (3 stuks)', 400, 'Gebakken deegstukken met varkensvlees en groenten.'],
                ['V7', 'Ebi Furai (3 stuks)', 500, 'Gefrituurde garnalen.'],
                ['V3', 'Saté Kung (3 stuks)', 850, 'Stokjes garnalen met zelfgemaakte satésaus.'],
                ['V1', 'Kiauw Thod (8 stuks)', 700, 'Gebakken deegjes gevuld met gekruid gemengd gehakt.'],
            ],
            'Salades' => [
                ['SA4', 'Laap Nua', 1850, 'Gehakte biefstuk, Thaise kruiden, uien, lente-ui en munt.', $spicy],
                ['SA2', 'Wakame Sarada', 550, 'Zeewiersalade.', null, true],
                ['SA3', 'Kani Sarada', 550, 'Krabsticksalade.'],
            ],
            'Maaltijdsoepen' => [
                ['S1', 'Tom Yam Koeng', 2250, 'Een pikant gekruide bouillon met citroen, Thaise kruiden, champignons en garnalen.', $spicy],
                ['S4', 'Tom Kha Koeng', 2250, 'Pikant gekruide bouillon met citroen, kokosmelk, champignons en garnalen.', $light],
                ['S3', 'Tom Kha Kai', 1850, 'Thaise kippensoep met citroen, kokosmelk, champignons en peper.', $light],
                ['SA1', 'Yam Neua', 1950, 'Pittige Thaise biefstuksalade.', $spicy],
                ['S2', 'Tom Yam Kai', 1850, 'Een pikant gekruide bouillon met citroen, Thaise kruiden, champignons en kip.', $spicy],
            ],
            'Kipgerechten' => [
                ['HK3', 'Kaeng Khiao Wan Kai', 2050, 'Fijn gesneden, gebakken kipfilet in zoete groene currypasta met sugarsnaps, cashewnoten en champignons.', $spicy],
                ['HK6', 'Phad Thai Kai', 2050, 'Gebakken rijstnoedels, saus, ei, kip, tofu, taugé en lente-ui.', $light],
                ['HK5', 'Massaman Kai', 2050, 'Gesneden kipfilet in rode currypasta, aardappel, ui, cashewnoten en kokosmelk.', $light],
                ['HK4', 'Phad Med Ma Muang Kai', 2050, 'Fijn gesneden, gebakken kipfilet in zoete bruine currypasta met sugarsnaps, uien, paprika, cashewnoten en champignons.', $light],
                ['HK2', 'Panaeng Kai', 2050, 'Fijn gesneden, gebakken kipfilet in zoete rode panaeng-currypasta met kokosmelk en sugarsnaps.', $spicy],
                ['HK1', 'Kaeng Kary Kai', 2050, 'Fijn gesneden, gebakken kipfilet in kokosmelk met gele currypasta, aardappel en uien.', $mild],
            ],
            'Ossenhaas & rundvlees' => [
                ['HR6', 'Kaeng Khiao Wan Neua', 2150, 'Fijn gesneden ossenhaas, Thaise groene kruidenpasta, kokosmelk en sugarsnaps.', $mild],
                ['HR4', 'Neua Phad Bai Kra Phauw', 2150, 'Fijn gesneden, gebakken ossenhaas met verse knoflook, diverse groenten en verse basilicum.', $extra],
                ['HR3', 'Neua Phad Phed', 2150, 'Fijn gesneden, gebakken ossenhaas in rode currypasta.', $spicy],
                ['HR2', 'Neua Yang Kratiam Prik Thai', 2150, 'Fijn gesneden ossenhaas, op de bakplaat gebakken. Met knoflook, witte peper en diverse groenten.', $mild],
                ['HR1', 'Neua Phad Nam Man Hoi', 2150, 'Fijn gesneden, gebakken ossenhaas, gemengde groenten en oestersaus.', $noChili],
                ['HR5', 'Panaeng Neua', 2150, 'Fijn gesneden ossenhaas, Thaise rode kruidenpasta, peteh-bonen en kokosmelk.', $spicy],
            ],
            'Varkenshaas' => [
                ['HV4', 'Khaeng Khiao Wan Mhoe', 2050, 'Fijn gesneden varkenshaas, Thaise groene kruidenpasta, kokosmelk en sugarsnaps.', $spicy],
                ['HV3', 'Mhoe Phad Phed', 2050, 'Fijn gesneden varkenshaas met rode currypasta en diverse groenten.', $spicy],
                ['HV2', 'Mhoe Yang Kratiam Prik Thai', 2050, 'Fijn gesneden varkenshaas met knoflook, cashewnoten, witte en zwarte peper.', $mild],
                ['HV1', 'Mhoe Phad Prieuw Waanh', 2050, 'Fijn gesneden, gebakken varkenshaas met zoetzure saus, ananas en diverse groenten.', $noChili],
            ],
            'Garnalen' => [
                ['HZ7', 'Phad Thai Koeng', 2450, 'Gebakken rijstnoedels, ei, garnalen, tofu, taugé en lente-ui.', $mild],
                ['HZ6', 'Koeng Phad Phad', 2450, 'Gebakken garnalen, broccoli, champignons, sugarsnaps, paprika, uien en lente-uien.', $mild],
                ['HZ5', 'Koeng Phad Sataw', 2450, 'Gebakken garnalen met chili en peteh-bonen.', $spicy],
                ['HZ4', 'Koeng Phad Phong Kari', 2450, 'Gebakken garnalen met gele curry, ei, uien, broccoli en paprika.', $mild],
                ['HZ3', 'Panaeng Koeng', 2450, 'Gebakken garnalen, rode kruidenpasta, kokosmelk en Thaise peteh-bonen.', $mild],
                ['HZ2', 'Koeng Prieuw Waanh', 2450, 'Gebakken garnalen met zoetzure saus en ananas, paprika, uien, tomaten en komkommer.', $noChili],
                ['HZ1', 'Kaeng Khiao Wan Koeng', 2450, 'Garnalen in groene curry, sugarsnaps en kokosmelk.', $spicy],
            ],
            'Vegetarische gerechten' => [
                ['VEG2', 'Phad Med Mamuang Tauhoe', 1900, 'Gebakken tofu met gemengde groenten: champignons, broccoli, uien, paprika, sugarsnaps en cashewnoten.', $light, true],
                ['VEG1', 'Phad Pak Namman Hoi', 1900, 'Gemengde groenten: champignons, broccoli, uien, paprika en sugarsnaps.', $mild, true],
                ['VEG3', 'Phad Pak Tauhoe', 1900, 'Gebakken tofu met knoflook, imitatiegarnalen, champignons, broccoli, uien, paprika, sugarsnaps en cashewnoten in Thaise sojasaus.', $mild, true],
                ['VEG5', 'Kiauw Wan Mhoe', 1900, 'Sugarsnaps, groene kruidenpasta en imitatievarkensvlees in kokosmelk.', $spicy, true],
            ],
            'Bijgerechten' => [
                ['BG1', 'Khao Pad Koeng', 1350, 'Gebakken rijst, tomaat, ui, ei en garnalen.'],
                ['BG2', 'Khao Pad Moe', 1150, 'Gebakken rijst, tomaat, ui, ei en varkensvlees.'],
            ],
            'Nagerechten' => [
                [null, 'Sticky rice met mango en kokos', 550, null, null, true],
                [null, 'Pon la mai ruam', 500, 'Gemengde Thaise vruchten met slagroom.', null, true],
            ],
            'Desserts' => [
                [null, 'Aardbeien', 675, 'Bavarois in ijsvorm.', null, true],
                [null, 'Sinaasappel', 675, 'Bavarois in ijsvorm.', null, true],
                [null, 'Bosvruchten', 675, 'Bavarois in ijsvorm.', null, true],
                [null, 'Chipolata', 675, 'Bavarois in ijsvorm.', null, true],
            ],
            'Frisdranken' => [
                [null, 'Coca-Cola', 300, 'Ook Coca-Cola Zero en Coca-Cola Light.'],
                [null, 'Sprite', 300], [null, 'Lipton Green Tea', 300], [null, 'Lipton Original', 300], [null, 'Cassis', 300],
                [null, 'Fanta', 300], [null, 'Spa rood en blauw', 300], [null, 'Appelsap', 300], [null, 'Sinas', 300],
                [null, 'Rivella', 300], [null, 'Tonic', 300], [null, 'Bitter lemon', 300], [null, 'Ginger ale', 300],
            ],
            'Bieren' => [
                [null, 'Singha (Thai)', 430], [null, 'Chang (Thai)', 430], [null, 'Bavaria Pilsener 5%', 320],
                [null, 'Bavaria Radler Citroen 0.0', 420], [null, 'Bavaria 0.0 (fles)', 320], [null, 'Bavaria Wit 0.0', 360],
                [null, 'La Trappe Witte Trappist 5,5%', 520], [null, 'La Trappe Blond 6,5%', 520], [null, 'La Trappe Dubbel 7%', 520],
            ],
            'Warme dranken' => [
                [null, 'Koffie', 290], [null, 'Thee', 250], [null, 'Verse muntthee met honing', 320], [null, 'Espresso', 290],
                [null, 'Dubbele espresso', 350], [null, 'Cappuccino', 390], [null, 'Irish Coffee', 800],
            ],
            'Wijnen' => [
                [null, 'Hardy\'s Chardonnay Semillon', 480, null, null, false, 'per fles € 22,00'],
                [null, 'Hardy\'s Cabernet Sauvignon-Merlot', 480, null, null, false, 'per fles € 22,00'],
                [null, 'Hardy\'s Shiraz Cabernet Sauvignon', 480, null, null, false, 'per fles € 22,00'],
                [null, 'Hardy\'s Shiraz Rosé', 480, null, null, false, 'per fles € 22,00'],
                [null, 'Champagne Cartier Premier Cru', 4250, 'Per fles van 75 cl.'],
                [null, 'Likeurtje (40 ml)', 450],
                [null, 'Diverse cocktails', 800],
                [null, 'Thaise wijn Spy (275 ml)', 625, null, null, false, 'per flesje'],
            ],
            'Sterke dranken' => [
                [null, 'Jack Daniel\'s whiskey 40% (40 ml)', 600], [null, 'Tullamore Dew Irish whiskey 40% (40 ml)', 600],
                [null, 'Mekhong Thaise rum 35% (40 ml)', 600], [null, 'SangSom Thaise rum 40% (40 ml)', 600],
                [null, 'Bacardi wit 37,5% (40 ml)', 600], [null, 'Cognac 40% (40 ml)', 600],
            ],
        ];

        foreach (array_keys($card) as $sectionIndex => $sectionName) {
            $section = MenuCardSection::create(['name' => $sectionName, 'sort_order' => $sectionIndex + 1]);

            foreach ($card[$sectionName] as $itemIndex => $item) {
                $section->items()->create([
                    'code' => $item[0],
                    'name' => $item[1],
                    'price' => $item[2],
                    'description' => $item[3] ?? null,
                    'spice_level' => $item[4] ?? null,
                    'is_vegetarian' => $item[5] ?? false,
                    'price_note' => $item[6] ?? null,
                    'sort_order' => $itemIndex,
                ]);
            }
        }
    }
}
