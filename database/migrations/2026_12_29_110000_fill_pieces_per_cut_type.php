<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Pieces / qty is now required on every butchering row and the total pieces
     * of a cut type across rows cannot exceed Animals cut.
     * Fill null pieces and clamp existing rows to their per-type limit.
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
            $used = [];
            $changed = false;

            foreach ($rows as &$row) {
                if (! is_array($row) || empty($row['part'])) {
                    continue;
                }

                $part = $row['part'];
                $remaining = max(0, $limit - ($used[$part] ?? 0));
                $pieces = isset($row['pieces']) && $row['pieces'] !== null ? (int) $row['pieces'] : $limit;

                if ($pieces < 1) {
                    $pieces = 1;
                }

                if ($pieces > $remaining) {
                    $pieces = max(1, $remaining);
                }

                if (($row['pieces'] ?? null) !== $pieces) {
                    $row['pieces'] = $pieces;
                    $changed = true;
                }

                $used[$part] = ($used[$part] ?? 0) + $pieces;
            }
            unset($row);

            if ($changed) {
                DB::table('cut_batches')->where('id', $batch->id)->update(['cut_rows' => json_encode($rows)]);
            }
        }
    }

    public function down(): void
    {
        // No-op: pieces are now required.
    }
};
