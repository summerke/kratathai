<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewOrderReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: __('New order :number for :slot', ['number' => $this->order->number, 'slot' => $this->order->slotLabel()]),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.orders.new-order',
        );
    }
}
