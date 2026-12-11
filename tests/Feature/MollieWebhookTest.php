<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Mail\NewOrderReceived;
use App\Mail\OrderConfirmation;
use App\Models\Order;
use App\Models\Setting;
use App\Services\MolliePaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Mockery\MockInterface;
use Tests\TestCase;

class MollieWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_paid_payment_marks_the_order_paid_once_and_sends_the_mails(): void
    {
        Mail::fake();
        Setting::put('order_notification_email', 'keuken@example.com');
        $order = Order::factory()->create();
        $this->mollieReports('paid');

        $this->post(route('webhooks.mollie'), ['id' => $order->mollie_payment_id])->assertOk();
        $this->post(route('webhooks.mollie'), ['id' => $order->mollie_payment_id])->assertOk();

        $order->refresh();
        $this->assertSame(PaymentStatus::Paid, $order->payment_status);
        $this->assertSame(OrderStatus::Paid, $order->status);
        $this->assertNotNull($order->paid_at);
        Mail::assertQueued(OrderConfirmation::class, 1);
        Mail::assertQueued(NewOrderReceived::class, fn (NewOrderReceived $mail): bool => $mail->hasTo('keuken@example.com'));
    }

    public function test_an_expired_payment_cancels_the_order_and_gives_the_slot_place_back(): void
    {
        $order = Order::factory()->create();
        $this->assertSame(1, Order::query()->holdingCapacity()->count());
        $this->mollieReports('expired');

        $this->post(route('webhooks.mollie'), ['id' => $order->mollie_payment_id])->assertOk();

        $order->refresh();
        $this->assertSame(PaymentStatus::Expired, $order->payment_status);
        $this->assertSame(OrderStatus::Cancelled, $order->status);
        $this->assertSame(0, Order::query()->holdingCapacity()->count());
    }

    public function test_a_late_payment_still_counts_as_paid(): void
    {
        $order = Order::factory()->create(['status' => OrderStatus::Cancelled, 'created_at' => now()->subHour()]);
        $this->mollieReports('paid');

        $this->post(route('webhooks.mollie'), ['id' => $order->mollie_payment_id])->assertOk();

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertSame(1, Order::query()->holdingCapacity()->count());
    }

    public function test_unknown_payments_are_acknowledged_without_changes(): void
    {
        $this->post(route('webhooks.mollie'), ['id' => 'tr_unknown'])->assertOk();
        $this->post(route('webhooks.mollie'))->assertStatus(400);
    }

    private function mollieReports(string $status): void
    {
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock
            ->shouldReceive('fetchStatus')->andReturn($status));
    }
}
