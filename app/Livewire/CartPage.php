<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * The order on its own page, for small screens where it does not fit next to the menu.
 */
class CartPage extends Component
{
    public function render(): View
    {
        return view('livewire.cart-page')->title(__('Your order'));
    }
}
