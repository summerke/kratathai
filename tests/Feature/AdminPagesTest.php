<?php

namespace Tests\Feature;

use App\Filament\Widgets\LatestOrders;
use App\Models\Announcement;
use App\Models\Dish;
use App\Models\MenuCardSection;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_admin_page_renders_for_an_admin(): void
    {
        $dish = Dish::factory()->create(['name' => 'Margherita']);
        $order = Order::factory()->paid()->create();
        OrderItem::factory()->for($order)->create(['name' => 'Margherita', 'options' => [['group' => 'Size', 'name' => 'Large', 'price' => 300]]]);
        $reservation = Reservation::factory()->create();
        $section = MenuCardSection::create(['name' => 'Voorgerechten']);
        $popup = Announcement::factory()->popup()->create();
        $section->items()->create(['name' => 'Saté Kai', 'price' => 750]);
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        foreach ([
            '/admin', '/admin/kitchen', '/admin/kitchen/display', '/admin/slots', '/admin/settings',
            '/admin/orders', "/admin/orders/{$order->ulid}",
            '/admin/dishes', '/admin/dishes/create', "/admin/dishes/{$dish->id}/edit",
            '/admin/categories', '/admin/categories/create',
            '/admin/option-groups', '/admin/option-groups/create',
            '/admin/delivery-zones', '/admin/delivery-zones/create',
            '/admin/opening-exceptions', '/admin/opening-exceptions/create',
            '/admin/announcements', '/admin/announcements/create', "/admin/announcements/{$popup->id}/edit",
            '/admin/promotions', '/admin/promotions/create',
            '/admin/reservations', '/admin/reservations/create', "/admin/reservations/{$reservation->ulid}/edit",
            '/admin/mail-logs', '/admin/users', '/admin/users/create', '/admin/users/'.auth()->id().'/edit',
            '/admin/menu-card-sections', '/admin/menu-card-sections/create', "/admin/menu-card-sections/{$section->id}/edit",
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_guests_and_non_admins_cannot_open_the_admin(): void
    {
        $this->get('/admin/kitchen')->assertRedirect('/admin/login');

        $this->actingAs(User::factory()->create(['is_admin' => false]))->get('/admin/kitchen')->assertForbidden();
    }

    public function test_the_admin_can_be_installed_as_an_app_that_opens_on_orders_and_reservations(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('<link rel="manifest" href="'.asset('admin.webmanifest').'">', false)
            ->assertSee('admin-sw.js', false);

        $manifest = json_decode((string) file_get_contents(public_path('admin.webmanifest')), true, flags: JSON_THROW_ON_ERROR);

        $this->assertSame('/admin', $manifest['start_url']);
        $this->assertSame('standalone', $manifest['display']);
        $this->assertSame(['/admin/orders', '/admin/reservations', '/admin/kitchen'], array_column($manifest['shortcuts'], 'url'));

        foreach ([...$manifest['icons'], ['src' => '/admin-offline.html'], ['src' => '/admin-sw.js']] as $file) {
            $this->assertFileExists(public_path(ltrim($file['src'], '/')));
        }

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('filament.admin.resources.orders.index'))->assertOk();
        $this->get(route('filament.admin.resources.reservations.index'))->assertOk();
    }

    public function test_the_order_and_reservation_lists_refresh_by_themselves(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Order::factory()->paid()->create();

        $orders = $this->get(route('filament.admin.resources.orders.index'))->assertOk()->getContent();
        $reservations = $this->get(route('filament.admin.resources.reservations.index'))->assertOk()->getContent();

        foreach ([$orders, $reservations] as $html) {
            $this->assertStringContainsString('wire:poll.10s', $html);
        }

        // Dashboard widgets load lazily, so the widget is rendered on its own.
        Livewire::test(LatestOrders::class)->assertSeeHtml('wire:poll.10s');
    }
}
