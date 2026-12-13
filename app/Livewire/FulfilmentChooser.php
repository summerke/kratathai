<?php

namespace App\Livewire;

use App\Enums\FulfilmentType;
use App\Exceptions\ShopException;
use App\Services\Cart;
use App\Services\ShopSettings;
use Illuminate\Contracts\View\View;
use Livewire\Component;

/**
 * Pickup or delivery, chosen before checkout. Delivery needs a postal code inside a delivery zone;
 * outside every zone only pickup is left.
 */
class FulfilmentChooser extends Component
{
    public string $type = '';

    public string $postalCode = '';

    public function mount(Cart $cart, ShopSettings $settings): void
    {
        $this->type = $cart->fulfilmentType()?->value ?? '';
        $this->postalCode = (string) $cart->postalCode();

        if ($this->type === '' && $settings->enabledFulfilmentTypes() === [FulfilmentType::Pickup]) {
            $this->choosePickup($cart);
        }
    }

    public function choosePickup(Cart $cart): void
    {
        $cart->choosePickup();
        $this->type = FulfilmentType::Pickup->value;
        $this->resetErrorBag();
        $this->dispatch('cart-updated');
    }

    public function showDelivery(): void
    {
        $this->type = FulfilmentType::Delivery->value;
    }

    public function checkPostalCode(Cart $cart): void
    {
        $this->resetErrorBag();

        try {
            $cart->chooseDelivery($this->postalCode);
        } catch (ShopException $exception) {
            $this->addError('postalCode', $exception->getMessage());
            $this->dispatch('cart-updated');

            return;
        }

        $this->postalCode = (string) $cart->postalCode();
        $this->dispatch('cart-updated');
    }

    public function render(Cart $cart, ShopSettings $settings): View
    {
        return view('livewire.fulfilment-chooser', [
            'enabledTypes' => $settings->enabledFulfilmentTypes(),
            'chosenType' => $cart->fulfilmentType(),
            'zone' => $cart->deliveryZone(),
            'pickupAddress' => $settings->get('address'),
            'pickupDeadline' => $settings->sameDayOrderDeadline(FulfilmentType::Pickup),
        ]);
    }
}
