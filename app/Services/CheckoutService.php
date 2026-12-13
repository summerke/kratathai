<?php

namespace App\Services;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\ShopException;
use App\Models\Order;
use App\Models\TimeSlot;
use App\Support\CartLine;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class CheckoutService
{
    /**
     * Highest tip a guest can add, in cents.
     */
    public const int MAX_TIP = 5000;

    /**
     * Open orders paid on handover that one email address or phone number can have within a day. Such an order goes
     * to the kitchen without a payment, so this keeps one person from flooding the kitchen with orders nobody collects.
     */
    public const int OPEN_HANDOVER_ORDERS_PER_GUEST = 2;

    public function __construct(
        private readonly Cart $cart,
        private readonly ShopSettings $settings,
        private readonly SlotReservation $reservation,
    ) {}

    /**
     * Turns the cart into an order in the chosen slot. Paid online, it awaits payment and the slot keeps the place
     * while the payment is open; a failed or expired payment gives it back. Paid in cash or by card on handover, the order
     * goes to the kitchen straight away.
     *
     * @param  array{customer_name: string, customer_email: string, customer_phone?: ?string, street?: ?string, house_number?: ?string, city?: ?string, notes?: ?string, user_id?: ?int}  $customer
     *
     * @throws ShopException
     */
    public function placeOrder(array $customer, string $slotDate, string $slotTime, int $tip = 0, PaymentMethod $paymentMethod = PaymentMethod::Online): Order
    {
        if (! $this->settings->acceptsOrders()) {
            throw new ShopException(__('We are not taking orders at the moment.'));
        }

        $type = $this->cart->fulfilmentType() ?? throw new ShopException($this->settings->fulfilmentEnabled(FulfilmentType::Delivery) ? __('Choose pickup or delivery first.') : __('Choose pickup first.'));
        $slotStart = CarbonImmutable::parse("{$slotDate} {$slotTime}");
        // Prices of the slot date: a promotion that runs then applies, also when ordering ahead.
        $lines = $this->cart->lines($slotStart);

        if ($lines->isEmpty()) {
            throw new ShopException(__('Your order is empty.'));
        }

        if (! in_array($paymentMethod, $this->settings->paymentMethodsFor($type), true)) {
            throw new ShopException(__('This payment method is not available for your order. Please choose another one.'));
        }

        if ($paymentMethod->isPaidOnHandover()) {
            $this->guardAgainstRepeatedHandoverOrders($customer);
        }

        $subtotal = $lines->sum(fn (CartLine $line): int => $line->total());
        $zone = null;

        if ($type === FulfilmentType::Delivery) {
            $zone = $this->cart->deliveryZone() ?? throw new ShopException(__('Sorry, we do not deliver to this postal code. You can still pick up your order.'));

            if ($subtotal < $zone->minimum_order) {
                throw new ShopException(__('The minimum order for delivery to :zone is :amount.', ['zone' => $zone->name, 'amount' => Money::format($zone->minimum_order)]));
            }

            if (blank($customer['customer_phone'] ?? null) || blank($customer['house_number'] ?? null)) {
                throw new ShopException(__('A phone number and house number are required for delivery.'));
            }
        }

        $unavailable = $lines->reject(fn (CartLine $line): bool => $line->dish->isAvailableFor($slotStart));

        if ($unavailable->isNotEmpty()) {
            throw new ShopException(__('Not available at the chosen time: :dishes. Remove it or choose another time.', [
                'dishes' => $unavailable->map(fn (CartLine $line): string => $line->dish->name)->unique()->join(', '),
            ]));
        }

        $deliveryCost = $zone?->deliveryCostFor($subtotal) ?? 0;
        $tip = $this->settings->tipsEnabled() ? max(0, min($tip, self::MAX_TIP)) : 0;
        $weight = $this->cart->capacityWeight($lines);

        return $this->reservation->reserve($slotDate, $slotTime, $type, $weight, function (TimeSlot $slot) use ($customer, $type, $zone, $lines, $subtotal, $deliveryCost, $tip, $weight, $paymentMethod): Order {
            $paysOnHandover = $paymentMethod->isPaidOnHandover();
            $order = Order::create([
                ...$customer,
                'status' => $paysOnHandover ? OrderStatus::Paid : OrderStatus::Pending,
                'payment_status' => $paysOnHandover ? PaymentStatus::PayOnHandover : PaymentStatus::Open,
                'payment_method' => $paymentMethod,
                'fulfilment_type' => $type,
                'time_slot_id' => $slot->id,
                'slot_date' => $slot->date->toDateString(),
                'slot_time' => $slot->time,
                'capacity_weight' => $weight,
                'postal_code' => $type === FulfilmentType::Delivery ? $this->cart->postalCode() : null,
                'delivery_zone_id' => $zone?->id,
                'subtotal' => $subtotal,
                'delivery_cost' => $deliveryCost,
                'tip' => $tip,
                'total' => $subtotal + $deliveryCost + $tip,
                'vat_total' => $this->vatTotal($lines, $subtotal, $deliveryCost),
            ]);

            $lines->each(fn (CartLine $line) => $order->items()->create([
                'dish_id' => $line->dish->id,
                'name' => $line->dish->name,
                'options' => $line->optionsSnapshot(),
                'removed_ingredients' => $line->removedIngredientNames(),
                'note' => $line->note,
                'unit_price' => $line->unitPrice(),
                'quantity' => $line->quantity,
                'total' => $line->total(),
                'vat_rate' => $line->dish->vat_rate,
                'promotion_name' => $line->promotionName(),
            ]));

            return $order;
        });
    }

    /**
     * VAT of the dishes plus the VAT in the delivery cost, which follows the dishes it delivers:
     * split over the VAT rates in proportion to their share of the subtotal. A tip carries no VAT here.
     *
     * @param  Collection<int, CartLine>  $lines
     */
    private function vatTotal(Collection $lines, int $subtotal, int $deliveryCost): int
    {
        $dishesVat = $lines->sum(fn (CartLine $line): int => Money::vatIncluded($line->total(), $line->dish->vat_rate));

        if ($deliveryCost === 0 || $subtotal === 0) {
            return $dishesVat;
        }

        $deliveryVat = $lines
            ->groupBy(fn (CartLine $line): int => $line->dish->vat_rate)
            ->map(fn (Collection $group, int $rate): int => Money::vatIncluded((int) round($deliveryCost * $group->sum(fn (CartLine $line): int => $line->total()) / $subtotal), $rate))
            ->sum();

        return $dishesVat + $deliveryVat;
    }

    /**
     * @param  array{customer_email: string, customer_phone?: ?string}  $customer
     *
     * @throws ShopException
     */
    private function guardAgainstRepeatedHandoverOrders(array $customer): void
    {
        if (blank($customer['customer_phone'] ?? null)) {
            throw new ShopException($this->settings->fulfilmentEnabled(FulfilmentType::Delivery) ? __('A phone number is required when you pay on pickup or delivery.') : __('A phone number is required when you pay on pickup.'));
        }

        $openOrders = Order::query()
            ->where('payment_method', '!=', PaymentMethod::Online)
            ->whereIn('status', OrderStatus::open())
            ->where('created_at', '>=', now()->subDay())
            ->where(fn ($query) => $query->where('customer_email', $customer['customer_email'])->orWhere('customer_phone', $customer['customer_phone']))
            ->count();

        if ($openOrders >= self::OPEN_HANDOVER_ORDERS_PER_GUEST) {
            throw new ShopException($this->settings->fulfilmentEnabled(FulfilmentType::Delivery)
                ? __('You already have :count open orders to pay on pickup or delivery. Please call us if you would like to order more.', ['count' => $openOrders])
                : __('You already have :count open orders to pay on pickup. Please call us if you would like to order more.', ['count' => $openOrders]));
        }
    }
}
