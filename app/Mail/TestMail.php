<?php

namespace App\Mail;

use App\Services\ShopSettings;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Sent from the settings page to check the mail server. Not queued, so the admin sees at once whether it worked.
 */
class TestMail extends Mailable
{
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Test mail from :shop', ['shop' => app(ShopSettings::class)->shopName()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.test',
        );
    }
}
