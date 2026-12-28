<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Move the cutting plan from Animal Lots into Cut Batches.
     *
     *  - cut_batches.cut_rows: butchering rows (part, pieces, weight_kg)
     *  - lots lose: cut_plan, animals_to_cut, slaughter_date, expiry_date
     *    (animals at the plant are alive; slaughter/expiry belong to the cut).
     *  - cut_type & quantity_kg become derived from the cut rows.
     */
    public function up(): void
    {
        Schema::table('cut_batches', function (Blueprint $table) {
            $table->json('cut_rows')->nullable()->after('animals_cut');
        });

        // Convert existing cut batches into rows.
        $batches = DB::table('cut_batches')->get();

        foreach ($batches as $batch) {
            $rows = null;

            // The demo cut was previously captured as a lot-level cutting plan.
            if ($batch->code === 'CUT-DEMO-01') {
                $plan = json_decode(DB::table('lots')->where('id', $batch->lot_id)->value('cut_plan') ?? 'null', true);

                if (is_array($plan) && $plan !== []) {
                    $rows = array_map(fn ($row) => [
                        'part' => $row['part'] ?? 'other',
                        'pieces' => $row['pieces'] ?? null,
                        'weight_kg' => $row['weight_kg'] ?? null,
                    ], $plan);
                }
            }

            if ($rows === null) {
                $rows = [[
                    'part' => $batch->cut_type ?: 'other',
                    'pieces' => null,
                    'weight_kg' => $batch->quantity_kg,
                ]];
            }

            $parts = array_values(array_unique(array_column($rows, 'part')));
            $total = round((float) array_sum(array_map(fn ($row) => (float) ($row['weight_kg'] ?? 0), $rows)), 3);

            DB::table('cut_batches')->where('id', $batch->id)->update([
                'cut_rows' => json_encode($rows),
                'cut_type' => count($parts) === 1 ? $parts[0] : 'mixed',
                'quantity_kg' => $total > 0 ? $total : $batch->quantity_kg,
            ]);
        }

        // Demo live weight for 10 pigs — 5 cut animals produced 600 kg (≈68% yield).
        DB::table('lots')->where('code', 'LOT-DEMO-01')->update(['live_weight_kg' => 1760]);

        Schema::table('lots', function (Blueprint $table) {
            $table->dropColumn(['cut_plan', 'animals_to_cut', 'slaughter_date', 'expiry_date']);
        });
    }

    public function down(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            $table->unsignedInteger('animals_to_cut')->default(0);
            $table->json('cut_plan')->nullable();
            $table->date('slaughter_date')->nullable();
            $table->date('expiry_date')->nullable();
        });

        DB::table('lots')->where('code', 'LOT-DEMO-01')->update(['live_weight_kg' => 900]);

        // Best-effort: rebuild a lot-level plan from the first cut batch's rows.
        $lots = DB::table('lots')->pluck('id');

        foreach ($lots as $lotId) {
            $batch = DB::table('cut_batches')->where('lot_id', $lotId)->orderBy('id')->first();

            if (! $batch) {
                continue;
            }

            $rows = json_decode($batch->cut_rows ?? 'null', true) ?: [];

            if ($rows !== []) {
                DB::table('lots')->where('id', $lotId)->update([
                    'cut_plan' => json_encode(array_map(fn ($row) => [
                        'part' => $row['part'] ?? 'other',
                        'animals' => $batch->animals_cut,
                        'pieces' => $row['pieces'] ?? null,
                        'weight_kg' => $row['weight_kg'] ?? null,
                    ], $rows)),
                    'animals_to_cut' => $batch->animals_cut,
                    'expiry_date' => $batch->expiry_date,
                ]);
            }
        }

        Schema::table('cut_batches', function (Blueprint $table) {
            $table->dropColumn('cut_rows');
        });
    }
};
