<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * cut_batches.cut_rows was created as "json". Filament's Source cut batches
     * multi-select runs "select distinct cut_batches.*" (belongsToMany join),
     * which PostgreSQL rejects for json columns because json has no equality
     * operator: SQLSTATE[42883] could not identify an equality operator for
     * type json. jsonb supports equality, so convert the column.
     */
    public function up(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE cut_batches ALTER COLUMN cut_rows TYPE jsonb USING cut_rows::jsonb');
        }
    }

    public function down(): void
    {
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE cut_batches ALTER COLUMN cut_rows TYPE json USING cut_rows::json');
        }
    }
};
