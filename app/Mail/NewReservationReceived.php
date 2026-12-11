<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewReservationReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('New reservation: :guests persons on :moment', ['guests' => $this->reservation->party_size, 'moment' => $this->reservation->label()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.reservations.new-reservation',
        );
    }
}
