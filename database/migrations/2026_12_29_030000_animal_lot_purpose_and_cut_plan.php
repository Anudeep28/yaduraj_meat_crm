<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Animal Lot clarity update:
     *  - purpose: why the animals are added to the plant (cutting / breeding / rearing / other)
     *  - cut_plan: quantified cutting-plan rows (part, animals used, pieces, weight kg)
     *    replacing the old multi-select cut_parts.
     *  - "In Cutting" status is replaced by "Live at Plant".
     */
    public function up(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            $table->string('purpose')->default('cutting')->after('species');
            $table->json('cut_plan')->nullable()->after('animals_to_cut');
        });

        // Convert legacy multi-select cut parts into quantified plan rows.
        $legacy = DB::table('lots')->select('id', 'cut_parts', 'animals_to_cut')->get();

        foreach ($legacy as $row) {
            $parts = json_decode($row->cut_parts ?? 'null', true);

            if (is_array($parts) && $parts !== []) {
                $plan = [];

                foreach ($parts as $part) {
                    if (! is_string($part) || $part === '') {
                        continue;
                    }

                    $plan[] = [
                        'part' => $part,
                        'animals' => max(1, (int) $row->animals_to_cut),
                        'pieces' => null,
                        'weight_kg' => null,
                    ];
                }

                if ($plan !== []) {
                    DB::table('lots')->where('id', $row->id)->update(['cut_plan' => json_encode($plan)]);
                }
            }
        }

        // Give the demo animal lots meaningful, quantified cutting plans.
        if (DB::table('lots')->where('code', 'LOT-DEMO-01')->exists()) {
            DB::table('lots')->where('code', 'LOT-DEMO-01')->update([
                'purpose' => 'cutting',
                'cut_plan' => json_encode([
                    ['part' => 'leg_piece', 'animals' => 5, 'pieces' => 10, 'weight_kg' => 240],
                    ['part' => 'head', 'animals' => 5, 'pieces' => 5, 'weight_kg' => 25],
                    ['part' => 'loin', 'animals' => 5, 'pieces' => 5, 'weight_kg' => 110],
                    ['part' => 'belly_ribs', 'animals' => 5, 'pieces' => 5, 'weight_kg' => 95],
                    ['part' => 'mince_trim', 'animals' => 5, 'pieces' => null, 'weight_kg' => 130],
                ]),
                'animals_to_cut' => 5,
            ]);
        }

        if (DB::table('lots')->where('code', 'LOT-DEMO-02')->exists()) {
            DB::table('lots')->where('code', 'LOT-DEMO-02')->update([
                'purpose' => 'cutting',
                'cut_plan' => json_encode([
                    ['part' => 'leg_piece', 'animals' => 6, 'pieces' => 12, 'weight_kg' => 60],
                    ['part' => 'head', 'animals' => 6, 'pieces' => 6, 'weight_kg' => 18],
                    ['part' => 'shoulder', 'animals' => 6, 'pieces' => 12, 'weight_kg' => 36],
                    ['part' => 'loin', 'animals' => 6, 'pieces' => 6, 'weight_kg' => 42],
                ]),
                'animals_to_cut' => 6,
            ]);
        }

        // "In Cutting" is no longer used — new/uncut lots are simply "Live at Plant".
        DB::table('lots')->where('status', 'in_cutting')->update(['status' => 'live']);

        Schema::table('lots', function (Blueprint $table) {
            $table->dropColumn('cut_parts');
        });
    }

    public function down(): void
    {
        Schema::table('lots', function (Blueprint $table) {
            $table->json('cut_parts')->nullable();
        });

        DB::table('lots')->where('status', 'live')->update(['status' => 'in_cutting']);

        Schema::table('lots', function (Blueprint $table) {
            $table->dropColumn(['purpose', 'cut_plan']);
        });
    }
};
