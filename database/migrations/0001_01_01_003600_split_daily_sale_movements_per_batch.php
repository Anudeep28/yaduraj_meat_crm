<?php

use App\Services\InventoryService;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Convert existing aggregate daily-sale out movements into per-batch split
     * movements (oldest expiry first) so each batch/lot's remaining is tracked
     * directly through the ledger.
     */
    public function up(): void
    {
        $pairs = DB::table('daily_sales')
            ->select('store_id', 'product_id')
            ->distinct()
            ->get();

        foreach ($pairs as $pair) {
            InventoryService::syncDailySaleMovements((int) $pair->store_id, (int) $pair->product_id);
        }
    }

    public function down(): void
    {
        // Split movements are equivalent in total to the old aggregate out
        // movement; no structural rollback is needed.
    }
};
