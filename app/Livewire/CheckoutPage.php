<?php

namespace App\Livewire;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\ShopException;
use App\Models\Order;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\Cart;
use App\Services\CheckoutService;
use App\Services\GuestOrders;
use App\Services\OrderPaymentHandler;
use App\Services\OrderPayments;
use App\Services\ShopSettings;
use App\Services\SlotPlanner;
use App\Support\CartLine;
use App\Support\Slot;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Throwable;

class CheckoutPage extends Component
{
    /**
     * Orders one IP address can place per ten minutes. Unpaid orders hold a slot place, so without a limit a script
     * could fill every slot of the evening.
     */
    private const int ORDERS_PER_IP = 5;

    /**
     * Orders paid on handover one IP address can place per hour: they go to the kitchen without a payment.
     */
    private const int HANDOVER_ORDERS_PER_IP_PER_HOUR = 3;

    /**
     * A person needs at least this many seconds to fill in the form; a script that is faster is refused.
     */
    private const int MIN_SECONDS_TO_FILL_IN = 3;

    /**
     * Honeypot: hidden from people, so only a bot fills it in.
     */
    public string $website = '';

    #[Locked]
    public int $formOpenedAt = 0;

    public string $slotDate = '';

    public string $slotTime = '';

    public string $customerName = '';

    public string $customerEmail = '';

    public string $customerPhone = '';

    public string $street = '';

    public string $houseNumber = '';

    public string $city = '';

    public string $notes = '';

    /**
     * Tip in cents.
     */
    public int $tip = 0;

    public string $paymentMethod = 'online';

    public function mount(Cart $cart, ShopSettings $settings, SlotPlanner $planner): void
    {
        $type = $cart->fulfilmentType();

        if ($cart->isEmpty() || $type === null || ! $settings->acceptsOrders() || ($type === FulfilmentType::Delivery && ($cart->deliveryZone() === null || $cart->missingForMinimum() > 0))) {
            $this->redirectRoute('menu', navigate: true);

            return;
        }

        $this->formOpenedAt = now()->getTimestamp();
        $this->fill(session('checkout.customer', []));
        $this->fillFromAccount();

        $firstDay = $planner->selectableDays($type, $cart->capacityWeight())[0] ?? null;

        if ($firstDay !== null) {
            $this->slotDate = $firstDay['date']->toDateString();
        }
    }

    /**
     * A logged-in guest starts with their name and email, and the phone and address of their last order.
     */
    private function fillFromAccount(): void
    {
        $user = Auth::user();

        if (! $user instanceof User) {
            return;
        }

        $this->customerName = $this->customerName ?: $user->name;
        $this->customerEmail = $this->customerEmail ?: $user->email;
        $lastOrder = $user->orders()->latest()->first();

        if ($lastOrder !== null) {
            $this->customerPhone = $this->customerPhone ?: (string) $lastOrder->customer_phone;
            $this->street = $this->street ?: (string) $lastOrder->street;
            $this->houseNumber = $this->houseNumber ?: (string) $lastOrder->house_number;
            $this->city = $this->city ?: (string) $lastOrder->city;
        }
    }

    public function chooseDate(string $date): void
    {
        $this->slotDate = $date;
        $this->slotTime = '';
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        $isDelivery = app(Cart::class)->fulfilmentType() === FulfilmentType::Delivery;
        $paysOnHandover = PaymentMethod::tryFrom($this->paymentMethod)?->isPaidOnHandover() ?? false;

        return [
            'slotDate' => ['required', 'date_format:Y-m-d'],
            'slotTime' => ['required', 'date_format:H:i'],
            'customerName' => ['required', 'string', 'max:255'],
            'customerEmail' => ['required', 'email', 'max:255'],
            'customerPhone' => [Rule::requiredIf($isDelivery || $paysOnHandover), 'nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s]{8,}$/'],
            'street' => [Rule::requiredIf($isDelivery), 'nullable', 'string', 'max:255'],
            'houseNumber' => [Rule::requiredIf($isDelivery), 'nullable', 'string', 'max:20'],
            'city' => [Rule::requiredIf($isDelivery), 'nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'tip' => ['integer', 'min:0', 'max:'.CheckoutService::MAX_TIP],
            'paymentMethod' => ['required', Rule::enum(PaymentMethod::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function validationAttributes(): array
    {
        return [
            'slotTime' => __('time'),
            'customerName' => __('name'),
            'customerEmail' => __('email address'),
            'customerPhone' => __('phone number'),
            'street' => __('street'),
            'houseNumber' => __('house number'),
            'city' => __('city'),
        ];
    }

    /**
     * @return array<string, string>
     */
    protected function messages(): array
    {
        return [
            'slotTime.required' => __('Choose a time.'),
            'customerPhone.required' => __('Fill in your phone number, so we can reach you about your order.'),
            'customerPhone.regex' => __('Fill in a valid phone number.'),
        ];
    }

    public function placeOrder(CheckoutService $checkout, OrderPayments $payments, Cart $cart, GuestOrders $guestOrders, OrderPaymentHandler $notifications): void
    {
        $this->validate();

        if ($this->website !== '' || now()->getTimestamp() - $this->formOpenedAt < self::MIN_SECONDS_TO_FILL_IN) {
            $this->dispatch('notify', message: __('Your order could not be placed. Please check your details and try again.'), type: 'error');

            return;
        }

        $throttleKey = 'checkout|'.request()->ip();
        $handoverThrottleKey = 'checkout-handover|'.request()->ip();
        $paysOnHandover = PaymentMethod::from($this->paymentMethod)->isPaidOnHandover();

        if (RateLimiter::tooManyAttempts($throttleKey, self::ORDERS_PER_IP) || ($paysOnHandover && RateLimiter::tooManyAttempts($handoverThrottleKey, self::HANDOVER_ORDERS_PER_IP_PER_HOUR))) {
            $this->dispatch('notify', message: __('Too many orders in a short time. Please try again in a few minutes.'), type: 'error');

            return;
        }

        $this->releaseUnpaidOrder();

        $isDelivery = $cart->fulfilmentType() === FulfilmentType::Delivery;
        $customer = [
            'customer_name' => trim($this->customerName),
            'customer_email' => trim($this->customerEmail),
            'customer_phone' => trim($this->customerPhone) ?: null,
            'street' => $isDelivery ? trim($this->street) : null,
            'house_number' => $isDelivery ? trim($this->houseNumber) : null,
            'city' => $isDelivery ? trim($this->city) : null,
            'notes' => trim($this->notes) ?: null,
            'user_id' => Auth::id(),
        ];

        session()->put('checkout.customer', $this->only(['customerName', 'customerEmail', 'customerPhone', 'street', 'houseNumber', 'city']));

        $paymentMethod = PaymentMethod::from($this->paymentMethod);

        try {
            $order = $checkout->placeOrder($customer, $this->slotDate, $this->slotTime, $this->tip, $paymentMethod);
        } catch (ShopException $exception) {
            $this->slotTime = '';
            $this->dispatch('notify', message: $exception->getMessage(), type: 'error');

            return;
        }

        RateLimiter::hit($throttleKey, 600);

        if ($paysOnHandover) {
            RateLimiter::hit($handoverThrottleKey, 3600);
        }

        if ($order->user_id === null) {
            $guestOrders->remember($order);
        }

        if ($paymentMethod->isPaidOnHandover()) {
            $notifications->notifyPlaced($order);
            $cart->clear();
            $this->dispatch('cart-updated');
            $this->redirect($order->trackingUrl(), navigate: true);

            return;
        }

        try {
            $checkoutUrl = $payments->createPayment($order);
        } catch (Throwable $exception) {
            Log::error('Creating the payment failed', ['order' => $order->number, 'exception' => $exception]);
            app(ActivityLogger::class)->actingAs('system', app(ShopSettings::class)->paymentProvider()->getLabel(), fn () => $order->update(['status' => OrderStatus::Cancelled]));
            $this->dispatch('notify', message: __('Payment could not be started. Please try again in a moment.'), type: 'error');

            return;
        }

        session()->put('checkout.pending_order', $order->ulid);

        $this->redirect($checkoutUrl);
    }

    /**
     * A guest who comes back to pay again gives up the place of their earlier, still unpaid order,
     * so one browser never holds more than one place. Should that payment still succeed, the webhook revives the order.
     */
    private function releaseUnpaidOrder(): void
    {
        $ulid = session('checkout.pending_order');

        if ($ulid === null) {
            return;
        }

        Order::query()
            ->where('ulid', $ulid)
            ->where('status', OrderStatus::Pending)
            ->where('payment_status', PaymentStatus::Open)
            ->first()
            // One model save rather than a query update, so the order's log shows it.
            ?->update(['status' => OrderStatus::Cancelled]);
    }

    public function render(Cart $cart, ShopSettings $settings, SlotPlanner $planner): View
    {
        $type = $cart->fulfilmentType() ?? FulfilmentType::Pickup;
        $days = $planner->selectableDays($type, $cart->capacityWeight());
        $chosenDay = collect($days)->first(fn (array $day): bool => $day['date']->toDateString() === $this->slotDate);
        // Show the prices of the chosen day, so a promotion that runs then is already visible.
        $lines = $cart->lines($chosenDay['date'] ?? null);
        $subtotal = $lines->sum(fn (CartLine $line): int => $line->total());
        $deliveryCost = $cart->deliveryCost($subtotal);
        $tip = $settings->tipsEnabled() ? $this->tip : 0;
        $paymentMethods = $settings->paymentMethodsFor($type);

        // A method that is not offered for this order (e.g. online without a set-up payment provider) falls back to the first one that is.
        if ($paymentMethods !== [] && ! in_array(PaymentMethod::tryFrom($this->paymentMethod), $paymentMethods, true)) {
            $this->paymentMethod = $paymentMethods[0]->value;
        }

        return view('livewire.checkout-page', [
            'paymentMethods' => $paymentMethods,
            'paysOnHandover' => PaymentMethod::from($this->paymentMethod)->isPaidOnHandover(),
            'type' => $type,
            'sameDayOrderDeadline' => $settings->sameDayOrderDeadline($type),
            'days' => $days,
            'availableSlots' => $chosenDay['slots'] ?? [],
            'slotTimes' => array_map(fn (Slot $slot): string => $slot->time(), $chosenDay['slots'] ?? []),
            'lines' => $lines,
            'postalCode' => $cart->postalCode(),
            'subtotal' => $subtotal,
            'deliveryCost' => $deliveryCost,
            'tip' => $tip,
            'total' => $subtotal + $deliveryCost + $tip,
            'settings' => $settings,
        ])->title(__('Checkout'));
    }
}
