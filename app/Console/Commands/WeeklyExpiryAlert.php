<?php

namespace App\Console\Commands;

use App\Mail\ExpiryAlertMail;
use App\Models\Store;
use App\Models\User;
use App\Services\InventoryService;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class WeeklyExpiryAlert extends Command
{
    protected $signature = 'meatlife:weekly-expiry-alert';

    protected $description = 'Email each shop manager a weekly summary of stock expiring within 7 days at their shop.';

    public function handle(): int
    {
        $expiring = collect(InventoryService::expiringLayers(7));
        $sent = 0;

        foreach (Store::shops()->orderBy('name')->get() as $shop) {
            $layers = $expiring->where('location', $shop->name)->values();

            if ($layers->isEmpty()) {
                continue;
            }

            $managers = User::role('shop-manager')->where('store_id', $shop->id)->get();

            if ($managers->isEmpty()) {
                continue;
            }

            $lines = $layers->map(function ($layer) {
                $when = $layer['days'] < 0 ? 'expired' : ($layer['days'] === 0 ? 'today' : $layer['days'].' day(s) left');

                return $layer['product'].' — '.number_format($layer['remaining'], 3).' '.$layer['unit'].' · '.$layer['batch'].' · expires '.Carbon::parse($layer['expiry'])->format('d M Y').' ('.$when.')';
            })->all();

            // Structured rows for the branded table in the expiry-alert email.
            $items = $layers->map(function ($layer) {
                return [
                    'location' => $layer['location'],
                    'product' => $layer['product'],
                    'batch' => $layer['batch'],
                    'remaining' => $layer['remaining'],
                    'unit' => $layer['unit'],
                    'expiry' => $layer['expiry'],
                    'days' => (int) $layer['days'],
                ];
            })->all();

            $summary = $shop->name.': '.$layers->count().' stock layer(s), '.number_format((float) $layers->sum('remaining'), 3).' '.$layers->first()['unit'].' expiring within 7 days.';

            // In-panel notification for each manager of this shop.
            Notification::make()
                ->title('Expiry alert — '.$shop->name)
                ->body($layers->count().' stock layer(s) expire within 7 days. Open the expiry tracker to use them first.')
                ->icon('heroicon-o-clock')
                ->warning()
                ->sendToDatabase($managers);

            // Best-effort email; never fail the command if mail is misconfigured.
            try {
                $emails = $managers->pluck('email')->filter()->unique()->values()->all();

                if ($emails !== []) {
                    Mail::to($emails)->send(new ExpiryAlertMail($shop->name, $lines, $layers->count(), $summary, $items));
                    $sent++;
                }
            } catch (\Throwable $e) {
                $this->warn('Expiry email for '.$shop->name.' failed: '.$e->getMessage());
            }

            $this->line($shop->name.': '.$layers->count().' layer(s) → '.$managers->count().' manager(s).');
        }

        $this->info('Weekly expiry alert emails sent for '.$sent.' shop(s).');

        return self::SUCCESS;
    }
}
