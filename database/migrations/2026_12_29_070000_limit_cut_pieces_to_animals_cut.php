<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Pieces / qty per butchering row can never exceed the Animals cut for that
     * Cut Batch. Existing rows (entered before this rule) are clamped down.
     */
    public function up(): void
    {
        $batches = DB::table('cut_batches')->select('id', 'animals_cut', 'cut_rows')->get();

        foreach ($batches as $batch) {
            $rows = json_decode($batch->cut_rows ?? 'null', true);

            if (! is_array($rows) || $rows === []) {
                continue;
            }

            $limit = max(1, (int) $batch->animals_cut);
            $changed = false;

            foreach ($rows as &$row) {
                if (! is_array($row)) {
                    continue;
                }

                if (isset($row['pieces']) && $row['pieces'] !== null && (int) $row['pieces'] > $limit) {
                    $row['pieces'] = $limit;
                    $changed = true;
                }
            }
            unset($row);

            if ($changed) {
                DB::table('cut_batches')->where('id', $batch->id)->update(['cut_rows' => json_encode($rows)]);
            }
        }
    }

    public function down(): void
    {
        // Not reversible — the original values violated the pieces ≤ animals-cut rule.
    }
};
