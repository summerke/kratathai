<?php

namespace Tests\Feature\Mcp;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Mail\OrderReadyForPickup;
use App\Mcp\Servers\RestaurantServer;
use App\Mcp\Tools\ListMenu;
use App\Mcp\Tools\ListSlots;
use App\Mcp\Tools\SaveDish;
use App\Mcp\Tools\SetDishAvailability;
use App\Mcp\Tools\SetHolidayMode;
use App\Mcp\Tools\SetOpeningHours;
use App\Mcp\Tools\SetSlotCapacity;
use App\Mcp\Tools\UpdateOrderStatus;
use App\Models\Dish;
use App\Models\OpeningException;
use App\Models\OptionGroup;
use App\Models\Order;
use App\Models\Setting;
use App\Models\TimeSlot;
use App\Models\User;
use App\Services\ShopSettings;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Passport;
use Tests\TestCase;

class RestaurantServerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // The OAuth keys are not in git; the token guard needs them even to refuse a request.
        if (! is_file(storage_path('oauth-private.key'))) {
            $this->artisan('passport:keys');
        }

        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        Setting::put('opening_hours', array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '17:00', 'closes' => '21:00'], range(1, 7)));
    }

    public function test_the_mcp_endpoint_requires_a_token_of_an_admin(): void
    {
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])->assertUnauthorized();

        Passport::actingAs(User::factory()->create(['is_admin' => false]), ['mcp:use'], 'api');
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])->assertForbidden();

        Passport::actingAs($this->admin(), ['mcp:use'], 'api');
        $this->postJson('/mcp', ['jsonrpc' => '2.0', 'id' => 1, 'method' => 'tools/list'])
            ->assertOk()
            ->assertSee('list_menu')
            ->assertSee('set_slot_capacity')
            ->assertSee('sales_summary');
    }

    public function test_oauth_metadata_is_available_for_claude(): void
    {
        $this->getJson('/.well-known/oauth-protected-resource')->assertOk();
        $this->getJson('/.well-known/oauth-authorization-server')->assertOk()->assertJsonStructure(['authorization_endpoint', 'token_endpoint']);
    }

    public function test_save_dish_creates_a_dish_with_its_option_groups(): void
    {
        $size = OptionGroup::factory()->exactlyOne()->create(['name' => 'Size']);

        RestaurantServer::actingAs($this->admin())->tool(SaveDish::class, [
            'name' => 'Pizza funghi',
            'category' => 'Pizza',
            'price' => 12.5,
            'labels' => ['vegetarian'],
            'allergens' => ['gluten', 'milk'],
            'option_group_ids' => [$size->id],
        ])->assertOk()->assertSee('Pizza funghi');

        $dish = Dish::query()->with('category', 'optionGroups')->sole();
        $this->assertSame(1250, $dish->price);
        $this->assertSame(9, $dish->vat_rate);
        $this->assertSame('Pizza', $dish->category->name);
        $this->assertSame(['vegetarian'], $dish->labels->map->value->all());
        $this->assertSame([$size->id], $dish->optionGroups->pluck('id')->all());
    }

    public function test_save_dish_changes_only_the_given_fields(): void
    {
        $dish = Dish::factory()->create(['name' => 'Tiramisu', 'price' => 650]);

        RestaurantServer::actingAs($this->admin())->tool(SaveDish::class, ['dish_id' => $dish->id, 'price' => 7])->assertOk();

        $this->assertSame(700, $dish->fresh()->price);
        $this->assertSame('Tiramisu', $dish->fresh()->name);
    }

    public function test_a_dish_can_be_marked_sold_out_today_and_list_menu_shows_it(): void
    {
        $dish = Dish::factory()->create();

        RestaurantServer::actingAs($this->admin())->tool(SetDishAvailability::class, ['dish_ids' => [$dish->id], 'sold_out_today' => true])->assertOk();

        $this->assertTrue($dish->fresh()->isSoldOutToday());
        RestaurantServer::actingAs($this->admin())->tool(ListMenu::class)->assertOk()->assertSee('"sold_out_today":true');

        $this->travelTo(CarbonImmutable::parse('2026-12-16 12:00'));
        $this->assertFalse($dish->fresh()->isSoldOutToday());
    }

    public function test_slots_can_be_listed_and_closed(): void
    {
        Order::factory()->paid()->inSlot('2026-12-15', '18:00')->create();

        RestaurantServer::actingAs($this->admin())->tool(ListSlots::class, ['date' => '2026-12-15', 'type' => 'pickup'])
            ->assertOk()
            ->assertSee('"time":"18:00"')
            ->assertSee('"booked":1');

        RestaurantServer::actingAs($this->admin())->tool(SetSlotCapacity::class, [
            'date' => '2026-12-15', 'type' => 'pickup', 'times' => ['18:15', '18:30'], 'closed' => true,
        ])->assertOk();

        $this->assertSame(2, TimeSlot::query()->where('is_closed', true)->count());

        RestaurantServer::actingAs($this->admin())->tool(SetSlotCapacity::class, [
            'date' => '2026-12-15', 'type' => 'pickup', 'times' => ['23:00'], 'capacity' => 2,
        ])->assertHasErrors();
    }

    public function test_opening_hours_and_exception_days_can_be_changed(): void
    {
        RestaurantServer::actingAs($this->admin())->tool(SetOpeningHours::class, ['action' => 'set_week_day', 'weekday' => 1, 'closed' => true])->assertOk();
        RestaurantServer::actingAs($this->admin())->tool(SetOpeningHours::class, ['action' => 'set_exception', 'date' => '2026-12-25', 'closed' => true, 'note' => 'Kerst'])->assertOk();

        $this->assertNull(app(ShopSettings::class)->openingHours()->hoursOn(1));
        $this->assertSame(['opens' => '17:00', 'closes' => '21:00'], app(ShopSettings::class)->openingHours()->hoursOn(2));
        $this->assertTrue(OpeningException::query()->sole()->is_closed);
    }

    public function test_an_order_moves_through_the_kitchen_flow_and_emails_the_guest(): void
    {
        Mail::fake();
        $paid = Order::factory()->paid()->create(['fulfilment_type' => FulfilmentType::Pickup]);
        $unpaid = Order::factory()->create();

        RestaurantServer::actingAs($this->admin())->tool(UpdateOrderStatus::class, ['number' => $paid->number, 'status' => 'next'])->assertOk();
        $this->assertSame(OrderStatus::InKitchen, $paid->fresh()->status);

        RestaurantServer::actingAs($this->admin())->tool(UpdateOrderStatus::class, ['number' => $paid->number, 'status' => 'out_for_delivery'])->assertHasErrors();

        RestaurantServer::actingAs($this->admin())->tool(UpdateOrderStatus::class, ['number' => $paid->number, 'status' => 'ready_for_pickup'])->assertOk();
        $this->assertSame(OrderStatus::ReadyForPickup, $paid->fresh()->status);
        Mail::assertQueued(OrderReadyForPickup::class, fn (OrderReadyForPickup $mail): bool => $mail->hasTo($paid->customer_email));

        RestaurantServer::actingAs($this->admin())->tool(UpdateOrderStatus::class, ['number' => $unpaid->number, 'status' => 'next'])->assertHasErrors();
    }

    public function test_a_holiday_can_be_planned_and_removed(): void
    {
        $admin = $this->admin();

        RestaurantServer::actingAs($admin)->tool(SetHolidayMode::class, ['action' => 'add', 'starts_on' => '2026-12-24', 'ends_on' => '2026-12-27', 'message' => 'Even dicht'])->assertOk();

        $settings = app(ShopSettings::class);
        $this->assertSame([['starts_on' => '2026-12-24', 'ends_on' => '2026-12-27', 'announce_from' => '2026-12-10', 'message' => 'Even dicht']], $settings->holidays());
        $this->assertTrue($settings->isHolidayOn(CarbonImmutable::parse('2026-12-27')));
        $this->assertFalse($settings->isHolidayOn(CarbonImmutable::parse('2026-12-28')));

        RestaurantServer::actingAs($admin)->tool(SetHolidayMode::class, ['action' => 'remove', 'starts_on' => '2026-12-24'])->assertOk();

        $this->assertSame([], $settings->holidays());
    }

    private function admin(): User
    {
        return User::factory()->create(['is_admin' => true]);
    }
}
