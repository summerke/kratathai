<?php

namespace App\Services;

use App\Enums\MailStatus;
use App\Models\MailLog;
use App\Models\Order;
use App\Models\Reservation;
use Illuminate\Contracts\Mail\Mailable as MailableContract;
use Illuminate\Mail\Events\MessageSent;
use Symfony\Component\Mime\Address;
use Throwable;

class MailLogger
{
    /**
     * Never throws: an error after the mail went out would make the queue send the same mail again.
     */
    public function logSent(MessageSent $event): void
    {
        rescue(fn () => $this->record(
            MailStatus::Sent,
            $event->data['__laravel_mailable'] ?? $event->data['__laravel_notification'] ?? 'mail',
            array_map(fn (Address $address): string => $address->getAddress(), $event->message->getTo()),
            $event->message->getSubject(),
            $event->data['order'] ?? $event->data['reservation'] ?? null,
        ));
    }

    public function logFailed(MailableContract $mailable, Throwable $exception): void
    {
        rescue(fn () => $this->record(
            MailStatus::Failed,
            $mailable::class,
            array_column($mailable->to, 'address'),
            $mailable->envelope()->subject,
            $mailable->order ?? $mailable->reservation ?? null,
            $exception->getMessage(),
        ));
    }

    /**
     * @param  array<int, string>  $recipients
     */
    private function record(MailStatus $status, string $type, array $recipients, ?string $subject, mixed $related, ?string $error = null): void
    {
        $related = $related instanceof Order || $related instanceof Reservation ? $related : null;

        MailLog::create([
            'status' => $status,
            'type' => $type,
            'recipient' => str(implode(', ', $recipients))->limit(490)->toString(),
            'subject' => $subject === null ? null : str($subject)->limit(490)->toString(),
            'related_type' => $related?->getMorphClass(),
            'related_id' => $related?->getKey(),
            'error' => $error === null ? null : str($error)->limit(2000)->toString(),
        ]);
    }
}
