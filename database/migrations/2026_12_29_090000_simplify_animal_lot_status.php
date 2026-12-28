<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Animal Lot status is no longer a manual field.
     *  - New lots default to "live" in the database.
     *  - The only stored values used are live / cut / recalled.
     *  - The display "State" (Live at Plant, Partly Cut, Fully Cut, Recalled) is
     *    derived from cut / deadstock counts and the recall flag.
     */
    public function up(): void
    {
        if (Schema::getConnection()->getDriverName() === 'pgsql') {
            DB::statement("ALTER TABLE lots ALTER COLUMN status SET DEFAULT 'live'");
        }

        // Normalise the retired manual statuses.
        $lots = DB::table('lots')->select('id', 'status')->get();

        foreach ($lots as $lot) {
            if (! in_array($lot->status, ['live', 'cut', 'recalled'], true)) {
                $cutAnimals = (int) DB::table('cut_batches')->where('lot_id', $lot->id)->sum('animals_cut');
                DB::table('lots')->where('id', $lot->id)->update([
                    'status' => $cutAnimals > 0 ? 'cut' : 'live',
                ]);
            }
        }
    }

    public function down(): void
    {
        // No-op: the retired manual statuses cannot be restored.
    }
};
