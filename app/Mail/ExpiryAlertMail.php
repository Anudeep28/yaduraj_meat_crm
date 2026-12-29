<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ExpiryAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<int, string>  $lines  Legacy pre-formatted lines, kept for backwards compatibility.
     * @param  array<int, array<string, mixed>>  $items  Structured expiry rows (location, product, batch, remaining, unit, expiry, days).
     */
    public function __construct(
        public string $shopName,
        public array $lines,
        public int $itemCount,
        public string $summary,
        public array $items = [],
    ) {
        $this->items = static::normalizeItems($this->items);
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

    /**
     * Normalise the structured rows and derive the presentation labels/badge tone used by the email view.
     *
     * Semantic tones: expired or <= 3 days left is "danger" (red), 4-7 days left is "warning" (amber);
     * anything further out falls back to a neutral badge so unexpected callers still render cleanly.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    protected static function normalizeItems(array $items): array
    {
        $normalized = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $days = (int) ($item['days'] ?? 0);
            $expiry = $item['expiry'] ?? null;
            $expiryLabel = '—';

            if ($expiry !== null && $expiry !== '') {
                try {
                    $expiryLabel = Carbon::parse($expiry)->format('d M Y');
                } catch (\Throwable) {
                    $expiryLabel = (string) $expiry;
                }
            }

            $normalized[] = [
                'location' => (string) ($item['location'] ?? ''),
                'product' => (string) ($item['product'] ?? '—'),
                'batch' => (string) ($item['batch'] ?? '—'),
                'remaining' => (float) ($item['remaining'] ?? 0),
                'unit' => (string) ($item['unit'] ?? ''),
                'expiry' => $expiry,
                'days' => $days,
                'expiry_label' => $expiryLabel,
                'days_label' => $days < 0 ? 'Expired' : ($days === 0 ? 'Today' : $days.'d'),
                'badge_tone' => $days <= 3 ? 'danger' : ($days <= 7 ? 'warning' : 'neutral'),
            ];
        }

        return $normalized;
    }
}
