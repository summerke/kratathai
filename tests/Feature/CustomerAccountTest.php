<?php

namespace Tests\Feature;

use App\Livewire\Account\ForgotPassword;
use App\Livewire\Account\Login;
use App\Livewire\Account\OrderHistory;
use App\Livewire\Account\Register;
use App\Livewire\Account\ResetPassword;
use App\Livewire\CheckoutPage;
use App\Models\Dish;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Setting;
use App\Models\User;
use App\Services\Cart;
use App\Services\GuestOrders;
use App\Services\MolliePaymentService;
use Carbon\CarbonImmutable;
use Illuminate\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Mockery\MockInterface;
use Tests\TestCase;

class CustomerAccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_guest_registers_and_gets_the_orders_placed_in_this_session(): void
    {
        $placedHere = Order::factory()->paid()->create(['customer_email' => 'sam@example.com']);
        $someoneElses = Order::factory()->paid()->create(['customer_email' => 'sam@example.com']);
        app(GuestOrders::class)->remember($placedHere);

        Livewire::test(Register::class)
            ->set('name', 'Sam Jansen')
            ->set('email', 'Sam@Example.com')
            ->set('password', 'frietmetmayo')
            ->set('password_confirmation', 'frietmetmayo')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('account.orders'));

        $user = User::query()->where('email', 'sam@example.com')->sole();
        $this->assertFalse($user->is_admin);
        $this->assertTrue(Auth::user()->is($user));
        $this->assertSame($user->id, $placedHere->fresh()->user_id);
        $this->assertNull($someoneElses->fresh()->user_id);
    }

    public function test_logging_in_checks_the_password_and_is_throttled(): void
    {
        User::factory()->create(['email' => 'sam@example.com', 'password' => Hash::make('frietmetmayo')]);

        foreach (range(1, 5) as $attempt) {
            Livewire::test(Login::class)->set('email', 'sam@example.com')->set('password', 'wrong')->call('login')->assertHasErrors('email');
        }

        Livewire::test(Login::class)->set('email', 'sam@example.com')->set('password', 'frietmetmayo')->call('login')->assertHasErrors('email');
        $this->assertGuest();
    }

    public function test_logging_in_opens_the_order_history(): void
    {
        User::factory()->create(['email' => 'sam@example.com', 'password' => Hash::make('frietmetmayo')]);

        Livewire::test(Login::class)
            ->set('email', 'sam@example.com')
            ->set('password', 'frietmetmayo')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('account.orders'));

        $this->assertAuthenticated();
    }

    public function test_the_history_shows_only_your_own_paid_orders(): void
    {
        $user = User::factory()->create();
        $mine = Order::factory()->paid()->for($user)->create(['status' => 'completed']);
        OrderItem::factory()->for($mine)->create(['name' => 'Kapsalon']);
        $onItsWay = Order::factory()->paid()->for($user)->create();
        OrderItem::factory()->for($onItsWay)->create(['name' => 'Frikandel']);
        $unpaid = Order::factory()->for($user)->create();
        OrderItem::factory()->for($unpaid)->create(['name' => 'Never paid']);
        $other = Order::factory()->paid()->create();
        OrderItem::factory()->for($other)->create(['name' => 'Someone else']);

        $this->actingAs($user);

        Livewire::test(OrderHistory::class)
            ->assertSee('Kapsalon')
            ->assertSee('Frikandel')
            ->assertSee(route('orders.show', $mine))
            ->assertDontSee('Never paid')
            ->assertDontSee('Someone else');
    }

    public function test_without_statuses_an_order_whose_day_has_passed_moves_to_earlier_orders(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        Setting::put('show_order_status', false);
        $user = User::factory()->create();
        $yesterday = Order::factory()->paid()->for($user)->inSlot('2026-12-14', '18:00')->create();
        $today = Order::factory()->paid()->for($user)->inSlot('2026-12-15', '18:00')->create();

        $this->actingAs($user);

        Livewire::test(OrderHistory::class)
            ->assertViewHas('activeOrders', fn ($orders): bool => $orders->pluck('id')->all() === [$today->id])
            ->assertViewHas('pastOrders', fn ($orders): bool => $orders->pluck('id')->all() === [$yesterday->id])
            ->assertDontSee(__('Received'));
    }

    public function test_guests_are_sent_to_the_customer_login_and_the_oauth_screen_to_the_admin_login(): void
    {
        if (! is_file(storage_path('oauth-private.key'))) {
            $this->artisan('passport:keys');
        }

        $this->get(route('account.orders'))->assertRedirect(route('login'));

        $redirectUri = 'https://claude.ai/api/mcp/auth_callback';
        $client = $this->postJson('/oauth/register', ['client_name' => 'Claude', 'redirect_uris' => [$redirectUri]])->assertSuccessful()->json();
        $this->get('/oauth/authorize?'.http_build_query([
            'client_id' => $client['client_id'],
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'mcp:use',
            'state' => 'xyz',
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', str_repeat('a', 64), true)), '+/', '-_'), '='),
            'code_challenge_method' => 'S256',
        ]))->assertRedirect('/admin/login');
    }

    public function test_a_forgotten_password_can_be_reset_with_the_emailed_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'sam@example.com']);

        Livewire::test(ForgotPassword::class)->set('email', 'sam@example.com')->call('sendLink')->assertSet('sent', true);
        Livewire::test(ForgotPassword::class)->set('email', 'nobody@example.com')->call('sendLink')->assertSet('sent', true);

        Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($user): bool {
            Livewire::test(ResetPassword::class, ['token' => $notification->token])
                ->set('email', $user->email)
                ->set('password', 'nieuwefriet1')
                ->set('password_confirmation', 'nieuwefriet1')
                ->call('resetPassword')
                ->assertHasNoErrors();

            return true;
        });

        $this->assertTrue(Hash::check('nieuwefriet1', $user->fresh()->password));
    }

    public function test_checkout_as_a_customer_fills_in_the_details_and_links_the_order(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
        $user = User::factory()->create(['name' => 'Sam Jansen', 'email' => 'sam@example.com']);
        Order::factory()->for($user)->paid()->create(['customer_phone' => '0612345678', 'created_at' => now()->subWeek()]);
        $this->actingAs($user);
        app(Cart::class)->add(Dish::factory()->create());
        app(Cart::class)->choosePickup();
        $this->mock(MolliePaymentService::class, fn (MockInterface $mock) => $mock->shouldReceive('createPayment')->andReturn('https://www.mollie.com/checkout/test'));

        Livewire::test(CheckoutPage::class)
            ->assertSet('customerName', 'Sam Jansen')
            ->assertSet('customerEmail', 'sam@example.com')
            ->assertSet('customerPhone', '0612345678')
            ->set('slotTime', '18:00')
            ->placeOrderAfterFillingIn()
            ->assertHasNoErrors();

        $this->assertSame(2, $user->orders()->count());
        $this->assertSame([], app(GuestOrders::class)->ulids());
    }
}
