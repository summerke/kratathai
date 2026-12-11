<?php

namespace App\Livewire;

use App\Services\Cart;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class CartCounter extends Component
{
    #[On('cart-updated')]
    public function refreshCount(): void
    {
        // Re-rendering reads the new count from the session.
    }

    public function render(Cart $cart): View
    {
        return view('livewire.cart-counter', ['count' => $cart->count()]);
    }
}
