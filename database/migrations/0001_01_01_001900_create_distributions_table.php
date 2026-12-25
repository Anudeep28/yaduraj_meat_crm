<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('distributions', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('from_store_id')->nullable()->constrained('stores')->nullOnDelete(); // null = plant/warehouse
            $table->foreignId('to_store_id')->constrained('stores')->restrictOnDelete();
            $table->string('vehicle_number')->nullable();
            $table->string('driver_name')->nullable();
            $table->decimal('temperature_c', 5, 2)->nullable();
            $table->timestamp('dispatched_at')->nullable();
            $table->timestamp('received_at')->nullable();
            $table->string('status')->default('drafted'); // drafted | dispatched | in_transit | delivered | cancelled
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributions');
    }
};
