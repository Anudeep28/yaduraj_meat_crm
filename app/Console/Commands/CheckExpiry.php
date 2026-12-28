<?php

namespace App\Console\Commands;

use App\Models\Lot;
use App\Models\ManufacturingBatch;
use Illuminate\Console\Command;

class CheckExpiry extends Command
{
    protected $signature = 'meatlife:check-expiry';

    protected $description = 'Report animal lots and manufacturing batches approaching or past their expiry date.';

    public function handle(): int
    {
        $lots = Lot::query()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays(7))
            ->where('status', '!=', 'recalled')
            ->count();

        $batches = ManufacturingBatch::query()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays(7))
            ->count();

        $this->info("{$lots} animal lot(s) and {$batches} manufacturing batch(es) are expiring within 7 days.");

        return self::SUCCESS;
    }
}
