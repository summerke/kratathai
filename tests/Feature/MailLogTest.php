<?php

namespace Tests\Feature;

use App\Enums\MailStatus;
use App\Filament\Pages\ShopSettingsPage;
use App\Filament\RelationManagers\MailLogsRelationManager;
use App\Filament\Resources\MailLogs\Pages\ListMailLogs;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Mail\OrderCancelled;
use App\Mail\OrderConfirmation;
use App\Mail\ReservationConfirmation;
use App\Mail\TestMail;
use App\Models\MailLog;
use App\Models\Order;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use RuntimeException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Tests\TestCase;

class MailLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_sent_mail_is_logged_with_the_order_it_is_about(): void
    {
        $order = Order::factory()->paid()->create();

        Mail::to('sam@example.com')->queue(new OrderConfirmation($order));

        $log = $order->mailLogs()->sole();
        $this->assertSame(
            [MailStatus::Sent, OrderConfirmation::class, 'sam@example.com', (new OrderConfirmation($order))->envelope()->subject, null],
            [$log->status, $log->type, $log->recipient, $log->subject, $log->error],
        );
        $this->assertNotNull($log->created_at);
    }

    public function test_a_mail_about_a_reservation_is_logged_on_that_reservation(): void
    {
        $reservation = Reservation::factory()->create();

        Mail::to('sam@example.com')->queue(new ReservationConfirmation($reservation));

        $this->assertSame(ReservationConfirmation::class, $reservation->mailLogs()->sole()->type);
    }

    public function test_a_password_reset_is_logged_without_an_order(): void
    {
        $user = User::factory()->create(['email' => 'sam@example.com']);

        Password::sendResetLink(['email' => $user->email]);

        $log = MailLog::sole();
        $this->assertSame([ResetPassword::class, 'sam@example.com', null], [$log->type, $log->recipient, $log->related_id]);
    }

    public function test_a_queued_mail_that_fails_is_logged_with_the_error(): void
    {
        $this->breakTheMailServer();
        $order = Order::factory()->paid()->create();

        try {
            Mail::to('sam@example.com')->queue(new OrderCancelled($order));
            $this->fail('The mail should not have been sent.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Mail server is down', $exception->getMessage());
        }

        $log = $order->mailLogs()->sole();
        $this->assertSame(
            [MailStatus::Failed, OrderCancelled::class, 'sam@example.com', 'Mail server is down'],
            [$log->status, $log->type, $log->recipient, $log->error],
        );
    }

    public function test_a_failed_test_mail_is_logged(): void
    {
        $this->breakTheMailServer();
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ShopSettingsPage::class)->callAction('sendTestMail', ['email' => 'sam@example.com']);

        $log = MailLog::sole();
        $this->assertSame([MailStatus::Failed, TestMail::class, 'sam@example.com'], [$log->status, $log->type, $log->recipient]);
    }

    public function test_a_mail_still_counts_as_sent_when_the_log_can_not_be_written(): void
    {
        MailLog::creating(fn () => throw new RuntimeException('Log is broken'));

        $sent = Mail::to('sam@example.com')->send(new TestMail);

        $this->assertNotNull($sent);
        $this->assertSame(0, MailLog::count());
    }

    public function test_the_admin_finds_mails_by_recipient_and_status(): void
    {
        $sent = MailLog::factory()->create(['recipient' => 'sam@example.com']);
        $failed = MailLog::factory()->failed()->create(['recipient' => 'lisa@example.com']);
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(ListMailLogs::class)
            ->assertCanSeeTableRecords([$failed, $sent], inOrder: true)
            ->searchTable('sam@')
            ->assertCanSeeTableRecords([$sent])
            ->assertCanNotSeeTableRecords([$failed])
            ->searchTable('')
            ->filterTable('status', MailStatus::Failed->value)
            ->assertCanSeeTableRecords([$failed])
            ->assertCanNotSeeTableRecords([$sent]);
    }

    public function test_the_order_shows_only_its_own_mails(): void
    {
        $order = Order::factory()->paid()->create();
        Mail::to('sam@example.com')->queue(new OrderConfirmation($order));
        $other = MailLog::factory()->create();
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        Livewire::test(MailLogsRelationManager::class, ['ownerRecord' => $order, 'pageClass' => ViewOrder::class])
            ->assertCanSeeTableRecords($order->mailLogs)
            ->assertCanNotSeeTableRecords([$other]);
    }

    public function test_the_nightly_clean_up_deletes_mails_older_than_twelve_months(): void
    {
        $this->travelTo('2026-12-16 03:30:00');
        $expired = MailLog::factory()->create(['created_at' => '2025-12-16 03:00:00']);
        $kept = MailLog::factory()->create(['created_at' => '2025-12-16 04:00:00']);

        $this->artisan('model:prune', ['--model' => [MailLog::class]])->assertSuccessful();

        $this->assertModelMissing($expired);
        $this->assertModelExists($kept);
    }

    public function test_the_clean_up_is_scheduled_every_night(): void
    {
        $cleanUps = collect(app(Schedule::class)->events())
            ->filter(fn (Event $event): bool => str_contains((string) $event->command, 'model:prune') && str_contains((string) $event->command, 'MailLog'));

        $this->assertSame(['30 3 * * *'], $cleanUps->pluck('expression')->values()->all());
    }

    private function breakTheMailServer(): void
    {
        Mail::extend('broken', fn (): AbstractTransport => new class extends AbstractTransport
        {
            protected function doSend(SentMessage $message): void
            {
                throw new RuntimeException('Mail server is down');
            }

            public function __toString(): string
            {
                return 'broken';
            }
        });
        config(['mail.mailers.broken' => ['transport' => 'broken'], 'mail.default' => 'broken']);
    }
}
