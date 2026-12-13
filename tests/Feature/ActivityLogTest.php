<?php

namespace Tests\Feature;

use App\Filament\RelationManagers\ActivityLogsRelationManager;
use App\Filament\Resources\Reservations\Pages\EditReservation;
use App\Livewire\ReservationDecision;
use App\Livewire\ReservationDetails;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use App\Services\OrderFulfilment;
use App\Services\ReservationBooking;
use App\Services\ShopSettings;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        app(ShopSettings::class)->update([
            'opening_hours' => array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '16:00', 'closes' => '22:00'], range(1, 7)),
            'reservations_need_confirmation' => true,
        ]);
    }

    public function test_the_log_tells_whether_the_guest_or_the_restaurant_cancelled_a_reservation(): void
    {
        $byGuest = $this->book('Sam Jansen');
        $byRestaurant = $this->book('Lisa de Vries');

        Livewire::test(ReservationDecision::class, ['reservation' => $byGuest])->call('confirm');
        Livewire::test(ReservationDetails::class, ['reservation' => $byGuest])->call('cancel');

        $this->actingAs(User::factory()->create(['is_admin' => true, 'name' => 'Johan']));
        app(ReservationBooking::class)->decline($byRestaurant, 'Vol');

        $this->assertSame([
            ['guest', 'Sam Jansen', 'status', __('Status: :from → :to', ['from' => __('Confirmed'), 'to' => __('Cancelled')])],
            ['email', null, 'status', __('Status: :from → :to', ['from' => __('Awaiting confirmation'), 'to' => __('Confirmed')])],
            ['guest', 'Sam Jansen', 'placed', __('Reservation made: :guests persons on :moment (:status)', ['guests' => 2, 'moment' => $byGuest->label(), 'status' => mb_strtolower(__('Awaiting confirmation'))])],
        ], $byGuest->activityLogs()->get()->map(fn ($log) => [$log->actor_type, $log->actor_name, $log->event, $log->description])->all());

        $declined = $byRestaurant->activityLogs()->first();
        $this->assertSame(['admin', 'Johan'], [$declined->actor_type, $declined->actor_name]);
        $this->assertStringContainsString(__('Reason: :reason', ['reason' => 'Vol']), $declined->description);
    }

    public function test_the_log_of_an_order_shows_who_moved_or_cancelled_it(): void
    {
        $order = Order::factory()->paid()->create(['customer_name' => 'Sam']);
        $this->actingAs(User::factory()->create(['is_admin' => true, 'name' => 'Wanida']));

        app(OrderFulfilment::class)->advance($order, notifyCustomer: false);
        app(OrderFulfilment::class)->cancel($order->fresh(), notifyCustomer: false, reason: 'Kip op');

        $logs = $order->activityLogs()->get();
        $this->assertSame(['admin', 'Wanida'], [$logs[0]->actor_type, $logs[0]->actor_name]);
        $this->assertStringContainsString(__('Cancelled'), $logs[0]->description);
        $this->assertStringContainsString('Kip op', $logs[0]->description);
        $this->assertStringContainsString(__('In the kitchen'), $logs[1]->description);
    }

    public function test_the_admin_sees_the_log_on_the_reservation(): void
    {
        $reservation = $this->book('Sam Jansen');
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ActivityLogsRelationManager::class, ['ownerRecord' => $reservation, 'pageClass' => EditReservation::class])
            ->assertOk()
            ->assertSee(__('Guest').' · Sam Jansen');
    }

    private function book(string $name): Reservation
    {
        return app(ReservationBooking::class)->book([
            'date' => '2026-12-16', 'time' => '19:00', 'party_size' => 2,
            'name' => $name, 'email' => 'gast@example.com', 'phone' => '0612345678', 'notes' => null,
        ]);
    }
}
