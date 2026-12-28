<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Livestock model:
     *  - Animal Lots replace supplier-based Lots (number of animals, animals to cut,
     *    cuts/parts, live weight). Supplier + received_at + quantity_kg are removed.
     *  - Cut Batches now record the number of animals cut and the kg produced.
     *  - Deadstock records animals that died before cutting.
     *  - 'received' is removed from lot statuses (new lots start In Cutting).
     */
    public function up(): void
    {
        // --- Lots: drop supplier + received + old quantity, add animal fields ---
        Schema::table('lots', function (Blueprint $table) {
            $table->dropConstrainedForeignId('supplier_id');
            $table->dropColumn(['received_at', 'quantity_kg']);
        });

        Schema::table('lots', function (Blueprint $table) {
            $table->unsignedInteger('animal_count')->default(0)->after('species');
            $table->unsignedInteger('animals_to_cut')->default(0)->after('animal_count');
            $table->json('cut_parts')->nullable()->after('animals_to_cut');
            $table->decimal('live_weight_kg', 12, 3)->nullable()->after('cut_parts');
        });

        DB::statement("ALTER TABLE lots ALTER COLUMN status SET DEFAULT 'in_cutting'");

        // --- Cut batches: how many animals were cut ---
        Schema::table('cut_batches', function (Blueprint $table) {
            $table->unsignedInteger('animals_cut')->default(0)->after('lot_id');
        });

        // --- Deadstock: animals that died before cutting ---
        Schema::create('deadstocks', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('lot_id')->constrained('lots')->cascadeOnDelete();
            $table->unsignedInteger('animal_count')->default(1);
            $table->decimal('weight_kg', 12, 3)->nullable();
            $table->string('reason')->nullable(); // illness | accident | natural | heat | other
            $table->timestamp('recorded_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // --- Data conversions for existing rows ---
        DB::table('lots')->where('status', 'received')->update(['status' => 'in_cutting']);

        // Old cutting "forms" (slice/mince/cube/primal/trim) -> new butchering cut parts.
        $cutTypeMap = [
            'slice' => 'mixed',
            'mince' => 'mince_trim',
            'cube' => 'mixed',
            'primal' => 'whole',
            'trim' => 'mince_trim',
        ];

        foreach ($cutTypeMap as $old => $new) {
            DB::table('cut_batches')->where('cut_type', $old)->update(['cut_type' => $new]);
        }

        // Backfill the demo lot/cut so existing demo data matches the new workflow.
        if (DB::table('lots')->where('code', 'LOT-DEMO-01')->exists()) {
            DB::table('lots')->where('code', 'LOT-DEMO-01')->update([
                'animal_count' => 10,
                'animals_to_cut' => 5,
                'cut_parts' => json_encode(['leg_piece', 'head', 'loin', 'belly_ribs', 'mince_trim']),
                'live_weight_kg' => 900,
            ]);
        }

        DB::table('cut_batches')->where('code', 'CUT-DEMO-01')->update(['animals_cut' => 5]);

        // --- Suppliers are removed (the company is its own supplier) ---
        Schema::dropIfExists('suppliers');

        $supplierPermissions = ['create suppliers', 'edit suppliers', 'delete suppliers'];

        if (Schema::hasTable('permissions')) {
            $permissionIds = DB::table('permissions')->whereIn('name', $supplierPermissions)->pluck('id');

            if ($permissionIds->isNotEmpty()) {
                if (Schema::hasTable('role_has_permissions')) {
                    DB::table('role_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
                }
                if (Schema::hasTable('model_has_permissions')) {
                    DB::table('model_has_permissions')->whereIn('permission_id', $permissionIds)->delete();
                }
                DB::table('permissions')->whereIn('id', $permissionIds)->delete();
            }
        }
    }

    public function down(): void
    {
        // Best-effort rollback of the schema changes (data is not restored).
        Schema::table('lots', function (Blueprint $table) {
            $table->dropColumn(['animal_count', 'animals_to_cut', 'cut_parts', 'live_weight_kg']);
        });

        Schema::table('cut_batches', function (Blueprint $table) {
            $table->dropColumn('animals_cut');
        });

        Schema::dropIfExists('deadstocks');

        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique();
            $table->string('contact_person')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('country')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('lots', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->timestamp('received_at')->nullable();
            $table->decimal('quantity_kg', 12, 3)->default(0);
        });

        DB::statement("ALTER TABLE lots ALTER COLUMN status SET DEFAULT 'received'");
    }
};
