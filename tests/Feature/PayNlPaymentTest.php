<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Filament\Pages\ShopSettingsPage;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Services\OrderFulfilment;
use App\Services\OrderPayments;
use App\Services\ShopSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PayNlPaymentTest extends TestCase
{
    use RefreshDatabase;

    private const string ID = '9f5cc332-8cd7-4242-b9c8-51941aa12837';

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.paynl' => ['at_code' => 'AT-1234-5678', 'token' => 'test-token', 'service_id' => 'SL-1234-5678', 'test_mode' => true]]);
        Setting::put('payment_provider', 'paynl');
        Http::preventStrayRequests();
    }

    public function test_a_payment_is_started_at_pay_nl(): void
    {
        URL::forceRootUrl('https://food.example.com');
        URL::forceScheme('https');
        Http::fake(['connect.pay.nl/*' => Http::response(['id' => self::ID, 'links' => ['redirect' => 'https://checkout.pay.nl/abc']], 201)]);
        $order = Order::factory()->create(['mollie_payment_id' => null, 'total' => 2450]);

        $url = app(OrderPayments::class)->createPayment($order);

        $this->assertSame('https://checkout.pay.nl/abc', $url);
        $this->assertSame(self::ID, $order->fresh()->paynl_order_id);
        Http::assertSent(fn (Request $request): bool => $request->method() === 'POST'
            && $request->url() === 'https://connect.pay.nl/v1/orders'
            && $request->hasHeader('Authorization', 'Basic '.base64_encode('AT-1234-5678:test-token'))
            && $request['serviceId'] === 'SL-1234-5678'
            && $request['amount'] === ['value' => 2450, 'currency' => 'EUR']
            && str_starts_with($request['returnUrl'], route('orders.show', $order).'?expires=')
            && $request['exchangeUrl'] === route('webhooks.paynl', $order)
            && $request['integration'] === ['test' => true]);
    }

    public function test_the_exchange_marks_the_order_paid_once(): void
    {
        Mail::fake();
        $order = $this->payNlOrder();
        $this->payNlReports(100);

        $this->post(route('webhooks.paynl', $order), ['action' => 'new_ppt'])->assertOk()->assertContent('TRUE|OK');
        $this->postJson(route('webhooks.paynl', $order), ['id' => self::ID])->assertOk()->assertExactJson(['result' => true]);

        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        Mail::assertQueued(OrderConfirmation::class, 1);
    }

    public function test_a_late_paid_report_does_not_revive_a_refunded_order(): void
    {
        Mail::fake();
        $order = $this->payNlOrder(['status' => OrderStatus::Cancelled, 'payment_status' => PaymentStatus::Refunded]);
        $this->payNlReports(100);

        $this->post(route('webhooks.paynl', $order))->assertOk();

        $this->assertSame(PaymentStatus::Refunded, $order->fresh()->payment_status);
        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        Mail::assertNothingQueued();
    }

    /**
     * @return array<string, array{int, PaymentStatus}>
     */
    public static function statusCodes(): array
    {
        return [
            'pending' => [50, PaymentStatus::Open],
            'authorised' => [95, PaymentStatus::Open],
            'canceled' => [-90, PaymentStatus::Canceled],
            'expired' => [-80, PaymentStatus::Expired],
            'denied' => [-63, PaymentStatus::Failed],
            'chargeback' => [-71, PaymentStatus::Open],
        ];
    }

    #[DataProvider('statusCodes')]
    public function test_the_exchange_applies_the_status(int $code, PaymentStatus $expected): void
    {
        $order = $this->payNlOrder();
        $this->payNlReports($code);

        $this->post(route('webhooks.paynl', $order))->assertOk();

        $this->assertSame($expected, $order->fresh()->payment_status);
    }

    public function test_an_unreachable_pay_nl_makes_the_exchange_fail_so_it_is_retried(): void
    {
        $order = $this->payNlOrder();
        Http::fake(['*' => Http::response([], 500)]);

        $this->post(route('webhooks.paynl', $order))->assertServerError();

        $this->assertSame(PaymentStatus::Open, $order->fresh()->payment_status);
    }

    public function test_the_return_link_with_pay_nl_parameters_opens_in_another_browser_and_picks_up_the_payment(): void
    {
        $order = $this->payNlOrder(['slot_date' => now()->addDay()->toDateString()]);
        $this->payNlReports(100);

        $this->get($order->trackingUrl().'&orderId=52305407020X2325&orderStatusId=100')->assertOk()->assertDontSee(__('Link expired'));

        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
    }

    public function test_online_payment_needs_the_pay_nl_details_when_pay_nl_is_chosen(): void
    {
        config(['services.paynl' => []]);

        $this->assertFalse(app(ShopSettings::class)->onlinePaymentAvailable());
    }

    public function test_the_owner_chooses_pay_nl_and_saves_the_token_encrypted(): void
    {
        config(['services.paynl' => []]);
        Setting::put('payment_provider', 'mollie');
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.payment_provider', 'paynl')
            ->set('data.paynl_at_code', 'AT-1111-2222')
            ->set('data.paynl_service_id', 'SL-3333-4444')
            ->set('data.new_paynl_api_token', 'secret-token')
            ->call('save')
            ->assertHasNoFormErrors()
            ->assertSet('data.new_paynl_api_token', null);

        $this->assertSame(['at_code' => 'AT-1111-2222', 'token' => 'secret-token', 'service_id' => 'SL-3333-4444', 'test_mode' => false], app(ShopSettings::class)->payNlCredentials());
        $this->assertSame('paynl', app(ShopSettings::class)->paymentProvider()->value);
        $this->assertNotSame('secret-token', Setting::query()->where('key', 'paynl_api_token')->value('value'));
    }

    public function test_a_missed_exchange_is_caught_up_by_the_sync_command(): void
    {
        $order = $this->payNlOrder(['created_at' => now()->subHour()]);
        $this->payNlReports(100);

        $this->artisan('shop:sync-open-payments')->assertSuccessful();

        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
    }

    public function test_cancelling_with_a_refund_refunds_at_pay_nl_even_after_switching_back_to_mollie(): void
    {
        Setting::put('payment_provider', 'mollie');
        $order = $this->payNlOrder(['status' => OrderStatus::Paid, 'payment_status' => PaymentStatus::Paid, 'total' => 1800]);
        Http::fake([
            'connect.pay.nl/*' => Http::response(['orderId' => '52305407020X2325', 'status' => ['code' => 100]]),
            'rest.pay.nl/*' => Http::response([]),
        ]);

        app(OrderFulfilment::class)->cancel($order, refund: true);

        $this->assertSame(PaymentStatus::Refunded, $order->fresh()->payment_status);
        Http::assertSent(fn (Request $request): bool => $request->method() === 'PATCH'
            && $request->url() === 'https://rest.pay.nl/v2/transactions/52305407020X2325/refund'
            && $request['amount'] === ['value' => 1800, 'currency' => 'EUR']);
    }

    public function test_a_refused_refund_leaves_the_order_as_it_was(): void
    {
        $order = $this->payNlOrder(['status' => OrderStatus::Paid, 'payment_status' => PaymentStatus::Paid]);
        Http::fake([
            'connect.pay.nl/*' => Http::response(['orderId' => '52305407020X2325', 'status' => ['code' => 100]]),
            'rest.pay.nl/*' => Http::response([], 422),
        ]);

        try {
            app(OrderFulfilment::class)->cancel($order, refund: true);
            $this->fail('The refund should have thrown.');
        } catch (RequestException) {
            $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
            $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        }
    }

    public function test_mollie_is_the_default_provider(): void
    {
        Setting::query()->delete();

        $this->assertSame('mollie', app(ShopSettings::class)->paymentProvider()->value);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function payNlOrder(array $attributes = []): Order
    {
        return Order::factory()->create(['mollie_payment_id' => null, 'paynl_order_id' => self::ID, ...$attributes]);
    }

    private function payNlReports(int $code): void
    {
        Http::fake(['connect.pay.nl/v1/orders/'.self::ID.'/status' => Http::response(['status' => ['code' => $code]])]);
    }
}
