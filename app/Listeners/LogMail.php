<?php

namespace App\Listeners;

use App\Services\MailLogger;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Mail\SendQueuedMailable;
use Illuminate\Queue\Events\JobFailed;

/**
 * Keeps the mail log: every mail that went out, and every queued mail that failed for good.
 */
class LogMail
{
    public function __construct(private MailLogger $logger) {}

    public function handleSent(MessageSent $event): void
    {
        $this->logger->logSent($event);
    }

    public function handleFailed(JobFailed $event): void
    {
        $payload = $event->job->payload();

        if (($payload['data']['commandName'] ?? null) !== SendQueuedMailable::class) {
            return;
        }

        // The order or reservation may be gone by now; then there is nothing left to log.
        $job = rescue(fn (): mixed => unserialize($payload['data']['command']));

        if ($job instanceof SendQueuedMailable) {
            $this->logger->logFailed($job->mailable, $event->exception);
        }
    }
}
