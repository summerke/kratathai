<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Livewire\Account\Register;
use App\Livewire\CheckoutPage;
use App\Mail\NewOrderReceived;
use App\Mail\OrderConfirmation;
use App\Models\Dish;
use App\Models\Order;
use App\Models\Setting;
use App\Models\User;
use App\Services\Cart;
use App\Services\GuestOrders;
use App\Services\MolliePaymentService;
use Carbon\CarbonImmutable;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Mockery\MockInterface;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_one_ip_address_can_not_keep_placing_orders(): void
    {
        $this->readyToCheckOut();

        foreach (range(1, 5) as $attempt) {
            $this->checkout()->assertRedirect('https://www.mollie.com/checkout/test');
        }

        $this->checkout()->assertNoRedirect()->assertDispatched('notify', type: 'error');
        $this->assertSame(5, Order::query()->count());
    }

    public function test_paying_again_gives_up_the_place_of_the_earlier_unpaid_order(): void
    {
        $this->readyToCheckOut();

        $this->checkout();
        $this->checkout();

        $this->assertSame([OrderStatus::Cancelled, OrderStatus::Pending], Order::query()->orderBy('id')->get()->map->status->all());
        $this->assertSame(1, Order::query()->holdingCapacity()->count());
    }

    public function test_guest_text_in_mails_can_not_become_a_link(): void
    {
        $order = Order::factory()->paid()->delivery()->create([
            'customer_name' => '[Betaal hier](https://evil.example/name)',
            'notes' => "Bel ons\n# [klik](https://evil.example/notes)",
            'street' => '[straat](https://evil.example/street)',
        ]);
        $order->items()->create(['name' => 'Friet', 'note' => '[x](https://evil.example/item)', 'unit_price' => 320, 'quantity' => 1, 'total' => 320, 'vat_rate' => 9]);

        foreach ([new NewOrderReceived($order), new OrderConfirmation($order)] as $mail) {
            $html = $mail->render();
            $this->assertDoesNotMatchRegularExpression('#href="https://evil\.example#', $html);
            $this->assertStringContainsString('https://evil.example', $html);
        }
    }

    public function test_registering_is_limited_per_ip_address(): void
    {
        foreach (range(1, 6) as $attempt) {
            Livewire::test(Register::class)
                ->set('name', "Guest {$attempt}")
                ->set('email', "guest{$attempt}@example.com")
                ->set('password', 'frietmetmayo')
                ->set('password_confirmation', 'frietmetmayo')
                ->call('register');
        }

        $this->assertSame(5, User::query()->count());
    }

    public function test_the_register_form_takes_the_email_from_the_session_not_the_url(): void
    {
        $order = Order::factory()->paid()->create(['customer_email' => 'sam@example.com']);
        app(GuestOrders::class)->remember($order);

        Livewire::withQueryParams(['email' => 'someone@else.example'])->test(Register::class)->assertSet('email', 'sam@example.com');
        $this->get(route('orders.show', $order))->assertDontSee('email=', escape: false);
    }

    public function test_is_admin_can_not_be_mass_assigned(): void
    {
        $user = User::create(['name' => 'Sneaky', 'email' => 'sneaky@example.com', 'password' => 'frietmetmayo', 'is_admin' => true]);

        $this->assertFalse((bool) $user->fresh()->is_admin);
    }

    public function test_the_admin_command_still_makes_an_admin(): void
    {
        $this->artisan('shop:create-admin', ['email' => 'owner@example.com'])
            ->expectsQuestion('Password (min. 12 characters)', 'eenlangwachtwoord')
            ->assertSuccessful();

        $this->assertTrue(User::query()->where('email', 'owner@example.com')->sole()->is_admin);
    }

    public function test_the_seeder_with_the_demo_admin_does_not_run_in_production(): void
    {
        $this->app->detectEnvironment(fn (): string => 'production');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, User::query()->count());
    }

    private function readyToCheckOut(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
        Setting::put('pickup_slot_capacity', 50);
        app(Cart::class)->add(Dish::factory()->create());
        app(Cart::class)->choosePickup();
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldReceive('createPayment')->andReturn('https://www.mollie.com/checkout/test'));
    }

    private function checkout(): Testable
    {
        return Livewire::test(CheckoutPage::class)
            ->set('slotTime', '18:00')
            ->set('customerName', 'Sam')
            ->set('customerEmail', 'sam@example.com')
            ->call('placeOrder');
    }
}
