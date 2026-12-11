<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use App\Models\MenuCardSection;
use App\Services\ShopSettings;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

/**
 * The restaurant's own pages, next to the order menu.
 */
class PageController extends Controller
{
    public function home(ShopSettings $settings): View
    {
        // Dishes with a photo first, so the showcase looks its best; at most six.
        $featuredDishes = Dish::query()
            ->active()
            ->whereHas('category', fn (Builder $query) => $query->where('is_active', true))
            ->orderByRaw('image_path is null')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        return view('pages.home', [
            'settings' => $settings,
            'featuredDishes' => $featuredDishes,
        ]);
    }

    public function menuCard(ShopSettings $settings): View
    {
        $sections = MenuCardSection::query()
            ->active()
            ->with(['items' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->get()
            ->filter(fn (MenuCardSection $section): bool => $section->items->isNotEmpty());

        return view('pages.menu-card', [
            'settings' => $settings,
            'sections' => $sections,
        ]);
    }

    public function catering(ShopSettings $settings): View
    {
        return view('pages.catering', [
            'settings' => $settings,
        ]);
    }
}
