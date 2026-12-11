<?php

namespace App\Livewire;

use App\Enums\FulfilmentType;
use App\Services\Cart;
use App\Services\ShopSettings;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * The guest's order next to the menu (and on the order page on mobile), with the way to checkout.
 */
class OrderSummary extends Component
{
    public function updateQuantity(Cart $cart, string $key, int $quantity): void
    {
        $cart->update($key, $quantity);
        $this->dispatch('cart-updated');
    }

    #[On('cart-updated')]
    public function refreshSummary(): void
    {
        // Re-rendering reads the cart from the session.
    }

    public function render(Cart $cart, ShopSettings $settings): View
    {
        $subtotal = $cart->subtotal();
        $type = $cart->fulfilmentType();
        $deliveryCost = $cart->deliveryCost($subtotal);
        $missingForMinimum = $cart->missingForMinimum($subtotal);

        return view('livewire.order-summary', [
            'lines' => $cart->lines(),
            'subtotal' => $subtotal,
            'type' => $type,
            'zone' => $cart->deliveryZone(),
            'deliveryCost' => $deliveryCost,
            'missingForMinimum' => $missingForMinimum,
            'canCheckout' => $settings->acceptsOrders() && $subtotal > 0 && $type !== null && ($type === FulfilmentType::Pickup || ($cart->deliveryZone() !== null && $missingForMinimum === 0)),
        ]);
    }
}
