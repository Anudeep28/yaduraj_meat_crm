<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LowStockDigestMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $lines,
        public int $itemCount,
        public string $summary,
        public array $expiryLines = [],
        public int $expiringCount = 0,
    ) {
    }

    public function envelope(): Envelope
    {
        $parts = [];

        if ($this->itemCount > 0) {
            $parts[] = $this->itemCount.' low';
        }

        if ($this->expiringCount > 0) {
            $parts[] = $this->expiringCount.' expiring';
        }

        return new Envelope(
            subject: 'Daily stock digest: '.(implode(' · ', $parts) ?: 'all good'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.low-stock-digest');
    }
}
