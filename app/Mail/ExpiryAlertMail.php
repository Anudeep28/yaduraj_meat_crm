<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExpiryAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $shopName,
        public array $lines,
        public int $itemCount,
        public string $summary,
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Expiry alert — '.$this->shopName.': '.$this->itemCount.' stock layer(s) expiring within 7 days',
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.expiry-alert');
    }
}
