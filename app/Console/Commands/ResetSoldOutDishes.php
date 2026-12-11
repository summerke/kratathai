<?php

namespace App\Console\Commands;

use App\Models\Dish;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/**
 * "Sold out today" already stops counting the next day; this clears the old dates so the admin shows them as available.
 */
#[Signature('menu:reset-sold-out')]
#[Description('Clear "sold out today" marks from earlier days')]
class ResetSoldOutDishes extends Command
{
    public function handle(): int
    {
        $count = Dish::query()->whereNotNull('sold_out_on')->whereDate('sold_out_on', '<', today())->update(['sold_out_on' => null]);

        $this->components->info("{$count} dishes available again.");

        return self::SUCCESS;
    }
}
