<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\InventoryService;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;

class LowStockDigest extends Command
{
    protected $signature = 'meatlife:low-stock-digest';

    protected $description = 'Send the daily stock digest (low stock + expiring stock) to admin and plant managers.';

    public function handle(): int
    {
        $rows = InventoryService::stockRows('all', true);
        $expiring = InventoryService::expiringLayers(7);

        if ($rows === [] && $expiring === []) {
            $this->info('No low or expiring stock. Nothing to send.');

            return self::SUCCESS;
        }

        // Low / out-of-stock lines by shop.
        $byShop = collect($rows)->groupBy('store');
        $lines = [];

        foreach ($byShop as $shop => $items) {
            $total = (float) $items->sum('restock_qty');
            $names = $items
                ->map(fn ($row) => $row['product'].' (need '.number_format($row['restock_qty'], 3).' kg)')
                ->implode(', ');

            $lines[] = $shop.': '.$items->count().' item(s), '.number_format($total, 3).' kg — '.$names;
        }

        // Expiring stock lines by location (oldest expiry first).
        $byLocation = collect($expiring)->groupBy('location');
        $expiryLines = [];

        foreach ($byLocation as $location => $items) {
            $parts = $items->take(4)->map(function ($item) {
                $when = $item['days'] < 0 ? 'expired' : ($item['days'] === 0 ? 'today' : $item['days'].'d');

                return $item['product'].' '.number_format($item['remaining'], 3).' kg '.$item['batch'].' ('.$when.')';
            })->implode('; ');

            $more = $items->count() > 4 ? ' +'.($items->count() - 4).' more' : '';

            $expiryLines[] = $location.': '.$items->count().' layer(s) — '.$parts.$more;
        }

        $body = implode(' | ', $lines);

        if ($expiryLines !== []) {
            $body .= ($body !== '' ? ' || ' : '').'Expiring ≤ 7 days: '.implode(' | ', $expiryLines);
        }

        if (strlen($body) > 1500) {
            $body = substr($body, 0, 1497).'...';
        }

        $titleParts = [];

        if ($rows !== []) {
            $titleParts[] = count($rows).' low';
        }

        if ($expiring !== []) {
            $titleParts[] = count($expiring).' expiring';
        }

        $title = 'Daily stock digest: '.implode(' · ', $titleParts);

        $recipients = User::role(['admin', 'plant-manager'])->get();

        if ($recipients->isNotEmpty()) {
            Notification::make()
                ->title($title)
                ->body($body)
                ->icon('heroicon-o-exclamation-triangle')
                ->warning()
                ->sendToDatabase($recipients);

            // Best-effort email digest; never fail the command if mail is misconfigured.
            try {
                $emails = $recipients->pluck('email')->filter()->unique()->values()->all();

                if ($emails !== []) {
                    \Illuminate\Support\Facades\Mail::to($emails)->send(
                        new \App\Mail\LowStockDigestMail(
                            $lines,
                            count($rows),
                            'Items below reorder level: '.count($rows).' across '.count($byShop).' shop(s). Expiring within 7 days: '.count($expiring).' stock layer(s).',
                            $expiryLines,
                            count($expiring),
                        )
                    );
                }
            } catch (\Throwable $e) {
                $this->warn('Email digest failed: '.$e->getMessage());
            }
        }

        $this->info($title.' — sent to '.$recipients->count().' recipient(s).');
        $this->line('Low stock: '.count($rows).' item(s); expiring ≤ 7 days: '.count($expiring).' layer(s).');

        return self::SUCCESS;
    }
}
