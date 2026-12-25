<?php

namespace App\Mail;

use App\Models\RestockRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RestockRequestAlert extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public RestockRequest $restockRequest)
    {
    }

    public function envelope(): Envelope
    {
        $product = $this->restockRequest->product?->name ?? 'product';
        $shop = $this->restockRequest->store?->name ?? 'shop';

        return new Envelope(
            subject: 'New restock request: '.$this->restockRequest->quantity_kg.' kg '.$product.' for '.$shop,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.restock-alert');
    }
}
