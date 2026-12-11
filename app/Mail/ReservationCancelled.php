<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * To the restaurant when the guest cancels, to the guest when the restaurant cancels.
 */
class ReservationCancelled extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation, public bool $byGuest) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Reservation cancelled: :moment', ['moment' => $this->reservation->label()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.reservations.cancelled',
        );
    }
}
