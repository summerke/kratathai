<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ReservationDeclined extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('Your reservation for :moment could not be confirmed', ['moment' => $this->reservation->label()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.reservations.declined',
        );
    }
}
