<?php

use App\Models\DishIngredient;
use App\Models\OptionGroup;
use App\Models\OrderItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Leaving ingredients out moves from shared option groups to the dish itself, so a dish only offers
     * what is on it. Existing "leave out" groups become ingredients of the dishes they were attached to.
     */
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->json('removed_ingredients')->nullable()->after('options')->comment('Snapshot: names of the ingredients left out');
        });

        $removalGroupIds = DB::table('option_groups')->where('removes_ingredients', true)->pluck('id');

        foreach ($removalGroupIds as $groupId) {
            $ingredients = DB::table('options')->where('option_group_id', $groupId)->orderBy('sort_order')->orderBy('id')->pluck('name');

            foreach (DB::table('dish_option_group')->where('option_group_id', $groupId)->pluck('dish_id') as $dishId) {
                foreach ($ingredients as $index => $name) {
                    DishIngredient::query()->firstOrCreate(['dish_id' => $dishId, 'name' => $name], ['sort_order' => $index]);
                }
            }

            OptionGroup::query()->whereKey($groupId)->delete();
        }

        OrderItem::query()->whereNotNull('options')->each(function (OrderItem $item): void {
            $options = collect($item->options);
            $removed = $options->filter(fn (array $option): bool => (bool) ($option['removed'] ?? false));

            if ($removed->isNotEmpty()) {
                $item->update([
                    'options' => $options->reject(fn (array $option): bool => (bool) ($option['removed'] ?? false))->values()->all(),
                    'removed_ingredients' => $removed->pluck('name')->values()->all(),
                ]);
            }
        });

        Schema::table('option_groups', function (Blueprint $table) {
            $table->dropColumn('removes_ingredients');
        });
    }

    /**
     * Restores the columns only; converted ingredients stay on their dishes.
     */
    public function down(): void
    {
        Schema::table('option_groups', function (Blueprint $table) {
            $table->boolean('removes_ingredients')->default(false)->after('max_choices');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('removed_ingredients');
        });
    }
};
