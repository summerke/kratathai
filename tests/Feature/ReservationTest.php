<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Livewire\ReservationDetails;
use App\Livewire\ReservationPage;
use App\Mail\NewReservationReceived;
use App\Mail\ReservationCancelled;
use App\Mail\ReservationConfirmation;
use App\Models\OpeningException;
use App\Models\Reservation;
use App\Services\ReservationPlanner;
use App\Services\ShopSettings;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Tuesday 15 December 2026, before opening time.
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        app(ShopSettings::class)->update([
            'contact_email' => 'info@example.com',
            'opening_hours' => array_map(fn (int $day): array => [
                'day' => $day,
                'is_open' => $day !== 1,
                'opens' => '16:00',
                'closes' => '22:00',
            ], range(1, 7)),
            'reservation_slot_minutes' => 30,
            'reservation_guests_per_slot' => 10,
            'reservation_max_party_size' => 8,
            'reservation_last_before_closing_minutes' => 90,
        ]);
    }

    public function test_arrival_times_follow_the_opening_hours_and_the_seats_left(): void
    {
        Reservation::factory()->create(['date' => '2026-12-15', 'time' => '18:00', 'party_size' => 8]);
        Reservation::factory()->cancelled()->create(['date' => '2026-12-15', 'time' => '18:30', 'party_size' => 8]);

        $times = collect(app(ReservationPlanner::class)->timesOn(Carbon::parse('2026-12-15'), 4))->keyBy('time');

        $this->assertSame(['16:00', '16:30', '17:00', '17:30', '18:00', '18:30', '19:00', '19:30', '20:00', '20:30'], $times->keys()->all());
        $this->assertFalse($times['18:00']['is_available']);
        $this->assertSame(2, $times['18:00']['seats_left']);
        $this->assertTrue($times['18:30']['is_available']);
    }

    public function test_closed_days_and_exception_days_have_no_times(): void
    {
        OpeningException::create(['date' => '2026-12-17', 'is_closed' => true]);
        $planner = app(ReservationPlanner::class);

        $this->assertSame([], $planner->timesOn(Carbon::parse('2026-12-21'), 2));
        $this->assertSame([], $planner->timesOn(Carbon::parse('2026-12-17'), 2));
        $this->assertNotContains('2026-12-17', array_map(fn (Carbon $date): string => $date->toDateString(), $planner->selectableDates()));
    }

    public function test_a_guest_reserves_a_table_and_both_sides_get_a_mail(): void
    {
        Mail::fake();

        Livewire::test(ReservationPage::class)
            ->set('partySize', 4)
            ->set('date', '2026-12-16')
            ->set('time', '19:00')
            ->set('name', 'Wanida Jansen')
            ->set('email', 'gast@example.com')
            ->set('phone', '06 12345678')
            ->set('notes', 'Verjaardag')
            ->call('book')
            ->assertHasNoErrors();

        $reservation = Reservation::query()->sole();
        $this->assertSame(ReservationStatus::Confirmed, $reservation->status);
        $this->assertSame(['2026-12-16', '19:00', 4, 'Verjaardag'], [$reservation->date->toDateString(), $reservation->time, $reservation->party_size, $reservation->notes]);
        Mail::assertQueued(ReservationConfirmation::class, fn (ReservationConfirmation $mail): bool => $mail->hasTo('gast@example.com'));
        Mail::assertQueued(NewReservationReceived::class, fn (NewReservationReceived $mail): bool => $mail->hasTo('info@example.com'));
    }

    public function test_one_ip_address_can_not_keep_reserving(): void
    {
        Mail::fake();
        $reserve = fn (string $time) => Livewire::test(ReservationPage::class)
            ->set('partySize', 2)
            ->set('date', '2026-12-16')
            ->set('time', $time)
            ->set('name', 'Script')
            ->set('email', 'iemand@example.com')
            ->set('phone', '0612345678')
            ->call('book');

        $reserve('18:00')->assertHasNoErrors();
        $reserve('18:30')->assertHasNoErrors();
        $reserve('19:00')->assertHasNoErrors();
        $reserve('19:30')->assertHasErrors('time');

        $this->assertSame(3, Reservation::query()->count());
        Mail::assertQueuedCount(6);
    }

    public function test_a_full_time_is_refused(): void
    {
        Mail::fake();
        Reservation::factory()->create(['date' => '2026-12-16', 'time' => '19:00', 'party_size' => 8]);

        Livewire::test(ReservationPage::class)
            ->set('partySize', 4)
            ->set('date', '2026-12-16')
            ->set('time', '19:00')
            ->set('name', 'Gast')
            ->set('email', 'gast@example.com')
            ->set('phone', '0612345678')
            ->call('book')
            ->assertHasErrors('time');

        $this->assertSame(1, Reservation::query()->count());
        Mail::assertNothingQueued();
    }

    public function test_a_group_above_the_online_maximum_is_refused(): void
    {
        Livewire::test(ReservationPage::class)
            ->set('partySize', 12)
            ->assertSet('partySize', 8);

        $this->assertFalse(app(ReservationPlanner::class)->isAvailable(Carbon::parse('2026-12-16'), '19:00', 9));
    }

    public function test_the_guest_cancels_through_the_link_and_the_seats_come_free(): void
    {
        Mail::fake();
        $reservation = Reservation::factory()->create(['date' => '2026-12-16', 'time' => '19:00', 'party_size' => 10]);

        Livewire::test(ReservationDetails::class, ['reservation' => $reservation])
            ->assertSee('19:00')
            ->call('cancel')
            ->assertHasNoErrors();

        $this->assertSame(ReservationStatus::Cancelled, $reservation->refresh()->status);
        $this->assertTrue(app(ReservationPlanner::class)->isAvailable(Carbon::parse('2026-12-16'), '19:00', 8));
        Mail::assertQueued(ReservationCancelled::class, fn (ReservationCancelled $mail): bool => $mail->byGuest && $mail->hasTo('info@example.com'));
    }

    public function test_a_past_reservation_cannot_be_cancelled_online(): void
    {
        $reservation = Reservation::factory()->create(['date' => '2026-12-14', 'time' => '19:00']);

        Livewire::test(ReservationDetails::class, ['reservation' => $reservation])
            ->call('cancel')
            ->assertHasErrors('cancel');

        $this->assertSame(ReservationStatus::Confirmed, $reservation->refresh()->status);
    }

    public function test_the_reservation_page_is_reached_by_its_ulid_only(): void
    {
        $reservation = Reservation::factory()->create();

        $this->get(route('reservations.show', $reservation))->assertOk()->assertSee($reservation->name);
        $this->get('/reservering/'.$reservation->id)->assertNotFound();
    }
}
