<?php

namespace App\Console\Commands;

use App\Models\CutBatch;
use App\Models\ManufacturingBatch;
use Illuminate\Console\Command;

class CheckExpiry extends Command
{
    protected $signature = 'meatlife:check-expiry';

    protected $description = 'Report cut batches and manufacturing batches approaching or past their expiry date.';

    public function handle(): int
    {
        $cuts = CutBatch::query()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays(7))
            ->count();

        $batches = ManufacturingBatch::query()
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', now()->addDays(7))
            ->count();

        $this->info("{$cuts} cut batch(es) and {$batches} manufacturing batch(es) are expiring within 7 days.");

        return self::SUCCESS;
    }
}
