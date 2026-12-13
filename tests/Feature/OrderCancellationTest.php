<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Mail\OrderCancelled;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderFulfilment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class OrderCancellationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_guest_gets_a_mail_with_the_reason_when_the_restaurant_cancels(): void
    {
        Mail::fake();
        $order = Order::factory()->paid()->create([
            'customer_email' => 'sam@example.com',
            'payment_method' => PaymentMethod::Cash,
            'payment_status' => PaymentStatus::PayOnHandover,
        ]);
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->callAction('cancel', ['reason' => 'De kip is op.', 'notify_customer' => true])
            ->assertHasNoActionErrors();

        $order->refresh();
        $this->assertSame([OrderStatus::Cancelled, 'De kip is op.'], [$order->status, $order->cancellation_reason]);
        Mail::assertQueued(OrderCancelled::class, function (OrderCancelled $mail) use ($order): bool {
            $html = $mail->render();

            return $mail->hasTo('sam@example.com')
                && str_contains($html, 'De kip is op')
                && str_contains($html, $order->number)
                && str_contains($html, __('You were going to pay on pickup or delivery, so there is nothing to pay.'));
        });
    }

    public function test_the_restaurant_can_cancel_without_mailing_the_guest(): void
    {
        Mail::fake();
        $order = Order::factory()->paid()->create();

        app(OrderFulfilment::class)->cancel($order, notifyCustomer: false, reason: 'Dubbel besteld');

        $this->assertSame('Dubbel besteld', $order->fresh()->cancellation_reason);
        Mail::assertNothingQueued();
    }

    public function test_an_order_that_was_never_paid_is_cancelled_without_a_mail(): void
    {
        Mail::fake();
        $order = Order::factory()->create(['status' => OrderStatus::Pending, 'payment_status' => PaymentStatus::Open]);

        app(OrderFulfilment::class)->cancel($order);

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        Mail::assertNothingQueued();
    }
}
