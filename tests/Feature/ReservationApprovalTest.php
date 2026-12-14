<?php

namespace Tests\Feature;

use App\Enums\ReservationStatus;
use App\Filament\Resources\Reservations\Pages\EditReservation;
use App\Filament\Resources\Reservations\Pages\ListReservations;
use App\Livewire\ReservationDecision;
use App\Mail\NewReservationReceived;
use App\Mail\ReservationConfirmation;
use App\Mail\ReservationDeclined;
use App\Mail\ReservationRequested;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ReservationBooking;
use App\Services\ReservationPlanner;
use App\Services\ShopSettings;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class ReservationApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Tuesday 15 December 2026, before opening time.
        $this->travelTo(CarbonImmutable::parse('2026-12-15 12:00'));
        app(ShopSettings::class)->update([
            'order_notification_email' => 'bestellingen@example.com',
            'opening_hours' => array_map(fn (int $day): array => ['day' => $day, 'is_open' => true, 'opens' => '16:00', 'closes' => '22:00'], range(1, 7)),
            'reservation_slot_minutes' => 30,
            'reservation_guests_per_slot' => 10,
            'reservation_last_before_closing_minutes' => 90,
            'reservations_need_confirmation' => true,
        ]);
    }

    public function test_a_request_waits_for_confirmation_and_already_holds_the_seats(): void
    {
        Mail::fake();

        $reservation = $this->book(partySize: 10);

        $this->assertSame(ReservationStatus::Pending, $reservation->status);
        Mail::assertQueued(ReservationRequested::class, fn (ReservationRequested $mail): bool => $mail->hasTo('gast@example.com'));
        Mail::assertNotQueued(ReservationConfirmation::class);
        Mail::assertQueued(NewReservationReceived::class, function (NewReservationReceived $mail) use ($reservation): bool {
            return $mail->hasTo('bestellingen@example.com') && str_contains($mail->render(), e($reservation->decisionUrl()));
        });
        $this->assertFalse(app(ReservationPlanner::class)->isAvailable(CarbonImmutable::parse('2026-12-16'), '19:00', 1));
    }

    public function test_the_button_in_the_mail_confirms_the_reservation_and_mails_the_guest(): void
    {
        Mail::fake();
        $reservation = $this->book();

        $this->get(route('reservations.decide', $reservation))->assertForbidden();
        $this->get($reservation->decisionUrl())->assertOk()->assertSee(__('Confirm reservation'));

        Livewire::test(ReservationDecision::class, ['reservation' => $reservation])
            ->call('confirm')
            ->assertHasNoErrors()
            ->call('confirm')
            ->assertHasErrors('decision');

        $this->assertSame(ReservationStatus::Confirmed, $reservation->fresh()->status);
        Mail::assertQueued(ReservationConfirmation::class, 1);
    }

    public function test_a_declined_request_frees_the_seats_and_tells_the_guest_why(): void
    {
        Mail::fake();
        $reservation = $this->book(partySize: 10);

        Livewire::test(ReservationDecision::class, ['reservation' => $reservation])
            ->set('declineReason', 'We zitten die avond vol.')
            ->call('decline')
            ->assertHasNoErrors();

        $reservation->refresh();
        $this->assertSame([ReservationStatus::Declined, 'We zitten die avond vol.'], [$reservation->status, $reservation->decline_reason]);
        Mail::assertQueued(ReservationDeclined::class, fn (ReservationDeclined $mail): bool => $mail->hasTo('gast@example.com') && str_contains($mail->render(), 'We zitten die avond vol.'));
        $this->assertTrue(app(ReservationPlanner::class)->isAvailable(CarbonImmutable::parse('2026-12-16'), '19:00', 10));
        $this->get(route('reservations.show', $reservation))->assertSee(__('We could not confirm this reservation'))->assertSee('We zitten die avond vol.');
    }

    public function test_the_admin_confirms_or_declines_from_the_list_that_opens_on_requests(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $first = $this->book();
        $second = $this->book(time: '19:30');

        Livewire::test(ListReservations::class)
            ->assertSet('activeTab', 'pending')
            ->callTableAction('confirm', $first)
            ->callTableAction('decline', $second, ['reason' => 'Besloten feest']);

        $this->assertSame(ReservationStatus::Confirmed, $first->fresh()->status);
        $this->assertSame([ReservationStatus::Declined, 'Besloten feest'], [$second->fresh()->status, $second->fresh()->decline_reason]);
    }

    public function test_reservations_can_be_closed_for_today_or_a_chosen_day(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $planner = app(ReservationPlanner::class);
        $settings = app(ShopSettings::class);

        Livewire::test(ListReservations::class)->callAction('toggleToday');
        Livewire::test(ListReservations::class)->callAction('closeDay', ['date' => '2026-12-18']);

        $this->assertSame(['2026-12-15', '2026-12-18'], $settings->closedReservationDates());
        $this->assertSame([], $planner->timesOn(CarbonImmutable::parse('2026-12-15'), 2));
        $this->assertSame([], $planner->timesOn(CarbonImmutable::parse('2026-12-18'), 2));
        $this->assertNotSame([], $planner->timesOn(CarbonImmutable::parse('2026-12-17'), 2));

        Livewire::test(ListReservations::class)->callAction('reopenDay', ['date' => '2026-12-18']);

        $this->assertSame(['2026-12-15'], $settings->closedReservationDates());
    }

    public function test_a_cancelled_reservation_can_not_be_put_back_to_awaiting_confirmation_by_hand(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $reservation = $this->book();
        app(ReservationBooking::class)->cancelByGuest($reservation);

        Livewire::test(EditReservation::class, ['record' => $reservation->getRouteKey()])
            ->fillForm(['status' => ReservationStatus::Pending->value])
            ->call('save')
            ->assertHasFormErrors(['status']);

        $this->assertSame(ReservationStatus::Cancelled, $reservation->fresh()->status);
    }

    public function test_without_the_setting_a_reservation_is_confirmed_right_away(): void
    {
        Mail::fake();
        app(ShopSettings::class)->update(['reservations_need_confirmation' => false]);

        $this->assertSame(ReservationStatus::Confirmed, $this->book()->status);
        Mail::assertQueued(ReservationConfirmation::class);
        Mail::assertNotQueued(ReservationRequested::class);
    }

    private function book(int $partySize = 2, string $time = '19:00'): Reservation
    {
        return app(ReservationBooking::class)->book([
            'date' => '2026-12-16', 'time' => $time, 'party_size' => $partySize,
            'name' => 'Sam', 'email' => 'gast@example.com', 'phone' => '0612345678', 'notes' => null,
        ]);
    }
}
