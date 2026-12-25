<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('manufacturing_batches', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->decimal('quantity', 12, 3)->default(0);
            $table->string('unit')->default('kg');
            $table->timestamp('produced_at')->nullable();
            $table->date('expiry_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('manufacturing_batch_cut_batch', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manufacturing_batch_id')->constrained('manufacturing_batches')->cascadeOnDelete();
            $table->foreignId('cut_batch_id')->constrained('cut_batches')->cascadeOnDelete();
            $table->decimal('quantity_kg', 12, 3)->default(0);
            $table->timestamps();
            $table->unique(['manufacturing_batch_id', 'cut_batch_id'], 'mfg_cut_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('manufacturing_batch_cut_batch');
        Schema::dropIfExists('manufacturing_batches');
    }
};
