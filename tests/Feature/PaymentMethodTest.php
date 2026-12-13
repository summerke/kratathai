<?php

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Exceptions\ShopException;
use App\Filament\Pages\KitchenScreen;
use App\Filament\Pages\ShopSettingsPage;
use App\Livewire\CheckoutPage;
use App\Livewire\OrderStatus as OrderStatusPage;
use App\Mail\NewOrderReceived;
use App\Mail\OrderConfirmation;
use App\Models\DeliveryZone;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Services\Cart;
use App\Services\CheckoutService;
use App\Services\GuestOrders;
use App\Services\MolliePaymentService;
use App\Services\OrderFulfilment;
use App\Services\ShopSettings;
use App\Support\Money;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Mockery\MockInterface;
use Tests\TestCase;

class PaymentMethodTest extends TestCase
{
    use RefreshDatabase;

    private const string TUESDAY = '2026-12-15';

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse(self::TUESDAY.' 12:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
        Setting::put('order_notification_email', 'keuken@example.com');
    }

    public function test_cash_is_offered_for_pickup_but_never_for_delivery(): void
    {
        Setting::put('pickup_cash_enabled', true);
        Setting::put('pickup_card_enabled', true);
        Setting::put('delivery_card_enabled', true);
        $settings = app(ShopSettings::class);

        $this->assertSame([PaymentMethod::Online, PaymentMethod::Cash, PaymentMethod::Card], $settings->paymentMethodsFor(FulfilmentType::Pickup));
        $this->assertSame([PaymentMethod::Online, PaymentMethod::Card], $settings->paymentMethodsFor(FulfilmentType::Delivery));

        Setting::put('pickup_cash_enabled', false);
        Setting::put('pickup_card_enabled', false);
        Setting::put('delivery_card_enabled', false);

        $this->assertSame([PaymentMethod::Online], $settings->paymentMethodsFor(FulfilmentType::Pickup));
        $this->assertSame([PaymentMethod::Online], $settings->paymentMethodsFor(FulfilmentType::Delivery));
    }

    public function test_online_payment_is_only_offered_with_a_mollie_key_and_the_switch_on(): void
    {
        config(['mollie.key' => null]);
        Setting::put('pickup_cash_enabled', true);
        Setting::put('pickup_card_enabled', true);
        $settings = app(ShopSettings::class);

        $this->assertFalse($settings->onlinePaymentAvailable());
        $this->assertSame([PaymentMethod::Cash, PaymentMethod::Card], $settings->paymentMethodsFor(FulfilmentType::Pickup));

        $settings->storeMollieApiKey('live_abcdefghijklmnopqrstuvwxyz12');

        $this->assertSame('live_abcdefghijklmnopqrstuvwxyz12', $settings->mollieApiKey());
        $this->assertNotSame('live_abcdefghijklmnopqrstuvwxyz12', Setting::query()->where('key', 'mollie_api_key')->value('value'));
        $this->assertSame([PaymentMethod::Online, PaymentMethod::Cash, PaymentMethod::Card], $settings->paymentMethodsFor(FulfilmentType::Pickup));

        Setting::put('online_payment_enabled', false);

        $this->assertSame([PaymentMethod::Cash, PaymentMethod::Card], $settings->paymentMethodsFor(FulfilmentType::Pickup));
    }

    public function test_without_online_payment_checkout_offers_cash_and_card_and_refuses_online(): void
    {
        config(['mollie.key' => null]);
        Setting::put('pickup_cash_enabled', true);
        Setting::put('pickup_card_enabled', true);
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->choosePickup();

        Livewire::test(CheckoutPage::class)
            ->assertSet('paymentMethod', PaymentMethod::Cash->value)
            ->assertSee(__('Pay in cash on pickup'))
            ->assertSee(__('Pay by card on pickup'))
            ->assertDontSee(__('Pay online now'));

        $this->expectExceptionMessage(__('This payment method is not available for your order. Please choose another one.'));

        app(CheckoutService::class)->placeOrder(['customer_name' => 'Sam', 'customer_email' => 'sam@example.com'], self::TUESDAY, '18:30', 0, PaymentMethod::Online);
    }

    public function test_the_mollie_key_is_saved_from_the_settings_page_and_never_shown_again(): void
    {
        config(['mollie.key' => null]);
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.new_mollie_api_key', 'test_abcdefghijklmnopqrstuvwxyz12')
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertSet('data.new_mollie_api_key', null)
            ->assertDontSee('test_abcdefghijklmnopqrstuvwxyz12');

        $this->assertSame('test_abcdefghijklmnopqrstuvwxyz12', app(ShopSettings::class)->mollieApiKey());

        Livewire::test(ShopSettingsPage::class)
            ->set('data.new_mollie_api_key', 'geen-sleutel')
            ->call('save')
            ->assertHasFormErrors(['new_mollie_api_key']);
    }

    public function test_a_cash_pickup_order_goes_to_the_kitchen_without_mollie(): void
    {
        Mail::fake();
        Setting::put('pickup_cash_enabled', true);
        $this->cart()->add(Dish::factory()->create(['name' => 'Pad Thai', 'price' => 1450]));
        $this->cart()->choosePickup();
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldNotReceive('createPayment'));

        $checkout = Livewire::test(CheckoutPage::class)
            ->set('slotTime', '18:30')
            ->set('customerName', 'Sam Jansen')
            ->set('customerEmail', 'sam@example.com')
            ->set('customerPhone', '06 12345678')
            ->set('paymentMethod', 'cash')
            ->assertSee(__('Place order'))
            ->placeOrderAfterFillingIn()
            ->assertHasNoErrors();

        $order = Order::query()->sole();
        $checkout->assertRedirect($order->trackingUrl());
        $this->assertStringContainsString(e($order->trackingUrl()), (new OrderConfirmation($order))->render());
        $this->assertSame([OrderStatus::Paid, PaymentStatus::PayOnHandover, PaymentMethod::Cash], [$order->status, $order->payment_status, $order->payment_method]);
        $this->assertTrue($this->cart()->isEmpty());
        Mail::assertQueued(OrderConfirmation::class, fn (OrderConfirmation $mail): bool => $mail->hasTo('sam@example.com'));
        Mail::assertQueued(NewOrderReceived::class, fn (NewOrderReceived $mail): bool => $mail->hasTo('keuken@example.com'));

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Livewire::test(KitchenScreen::class)->assertSee('Pad Thai')->assertSee(__('Cash on pickup').': '.Money::format(1450));
    }

    public function test_cash_can_not_be_forced_for_delivery(): void
    {
        Setting::put('pickup_cash_enabled', true);
        DeliveryZone::factory()->create(['postal_codes' => '5751', 'minimum_order' => 0]);
        $this->cart()->add(Dish::factory()->create());
        $this->cart()->chooseDelivery('5751LD');
        $customer = ['customer_name' => 'Sam', 'customer_email' => 'sam@example.com', 'customer_phone' => '0612345678', 'street' => 'Molenstraat', 'house_number' => '6', 'city' => 'Deurne'];

        $this->expectException(ShopException::class);

        try {
            app(CheckoutService::class)->placeOrder($customer, self::TUESDAY, '18:00', 0, PaymentMethod::Cash);
        } finally {
            $this->assertSame(0, Order::query()->count());
        }
    }

    public function test_handing_over_a_card_delivery_marks_it_paid(): void
    {
        $order = Order::factory()->delivery()->inSlot(self::TUESDAY, '18:00', FulfilmentType::Delivery)->create([
            'status' => OrderStatus::OutForDelivery,
            'payment_status' => PaymentStatus::PayOnHandover,
            'payment_method' => PaymentMethod::Card,
        ]);

        app(OrderFulfilment::class)->advance($order, notifyCustomer: false);

        $order->refresh();
        $this->assertSame(OrderStatus::Completed, $order->status);
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertNotNull($order->paid_at);
    }

    public function test_the_guest_sees_how_the_order_is_paid(): void
    {
        $order = Order::factory()->create([
            'status' => OrderStatus::InKitchen,
            'payment_status' => PaymentStatus::PayOnHandover,
            'payment_method' => PaymentMethod::Card,
            'total' => 2800,
        ]);

        app(GuestOrders::class)->remember($order);

        Livewire::test(OrderStatusPage::class, ['order' => $order])
            ->assertSee(__('Thank you for your order!'))
            ->assertSee(__('Card on pickup').': '.Money::format(2800))
            ->assertSeeInOrder([__('Payment method'), __('Card on pickup')]);
    }

    private function cart(): Cart
    {
        return app(Cart::class);
    }
}
