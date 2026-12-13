<?php

namespace Tests\Feature;

use App\Enums\FulfilmentType;
use App\Filament\Pages\ShopSettingsPage;
use App\Mail\TestMail;
use App\Models\User;
use App\Services\ShopSettings;
use Filament\Notifications\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class ShopSettingsPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_pickup_and_delivery_each_get_their_own_maximum_per_weekday_and_last_time(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.pickup_slot_capacity_by_weekday.6', '9')
            ->set('data.delivery_slot_capacity_by_weekday.6', '4')
            ->set('data.last_slot_before_closing_minutes', '15')
            ->set('data.delivery_last_slot_before_closing_minutes', '45')
            ->call('save')
            ->assertHasNoFormErrors();

        $settings = app(ShopSettings::class);
        $this->assertSame(9, $settings->slotCapacityByWeekday(FulfilmentType::Pickup)[6]);
        $this->assertNull($settings->slotCapacityByWeekday(FulfilmentType::Pickup)[5]);
        $this->assertSame(4, $settings->slotCapacityByWeekday(FulfilmentType::Delivery)[6]);
        $this->assertSame(15, $settings->lastSlotBeforeClosingMinutes(FulfilmentType::Pickup));
        $this->assertSame(45, $settings->lastSlotBeforeClosingMinutes(FulfilmentType::Delivery));
    }

    public function test_several_holidays_can_be_planned_ahead(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.holidays', [
                'b' => ['starts_on' => '2027-07-20', 'ends_on' => '2027-08-10', 'announce_from' => null, 'message' => ''],
                'a' => ['starts_on' => '2027-01-01', 'ends_on' => '2027-02-03', 'announce_from' => '2026-12-01', 'message' => 'Wij zijn op vakantie.'],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame([
            ['starts_on' => '2027-01-01', 'ends_on' => '2027-02-03', 'announce_from' => '2026-12-01', 'message' => 'Wij zijn op vakantie.'],
            ['starts_on' => '2027-07-20', 'ends_on' => '2027-08-10', 'announce_from' => '2027-07-06', 'message' => null],
        ], app(ShopSettings::class)->holidays());
    }

    public function test_a_holiday_can_not_end_before_it_starts(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->set('data.holidays', ['a' => ['starts_on' => '2027-02-03', 'ends_on' => '2027-01-01', 'message' => '']])
            ->call('save')
            ->assertHasFormErrors(['holidays.a.ends_on']);
    }

    public function test_a_test_mail_is_sent_right_away_to_the_address_the_admin_chooses(): void
    {
        Mail::fake();
        $this->actingAs(User::factory()->create(['is_admin' => true, 'email' => 'eigenaar@example.com']));

        Livewire::test(ShopSettingsPage::class)
            ->mountAction('sendTestMail')
            ->assertActionDataSet(['email' => 'eigenaar@example.com'])
            ->setActionData(['email' => 'keuken@example.com'])
            ->callMountedAction()
            ->assertHasNoActionErrors()
            ->assertNotified(__('Test mail sent to :email', ['email' => 'keuken@example.com']));

        Mail::assertSent(TestMail::class, fn (TestMail $mail): bool => $mail->hasTo('keuken@example.com'));
        Mail::assertNothingQueued();
    }

    public function test_a_failing_mail_server_shows_why_the_test_mail_failed(): void
    {
        Mail::shouldReceive('to')->andThrow(new TransportException('Connection to smtp.strato.com:465 refused'));
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)
            ->callAction('sendTestMail', ['email' => 'keuken@example.com'])
            ->assertNotified(
                Notification::make()
                    ->title(__('The test mail could not be sent'))
                    ->body('Connection to smtp.strato.com:465 refused')
                    ->danger()
                    ->persistent(),
            );
    }
}
