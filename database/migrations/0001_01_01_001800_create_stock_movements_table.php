<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->nullable()->constrained('stores')->nullOnDelete(); // null = plant/warehouse
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->foreignId('lot_id')->nullable()->constrained('lots')->nullOnDelete();
            $table->foreignId('cut_batch_id')->nullable()->constrained('cut_batches')->nullOnDelete();
            $table->foreignId('manufacturing_batch_id')->nullable()->constrained('manufacturing_batches')->nullOnDelete();
            $table->string('type'); // in | out | adjust
            $table->decimal('quantity', 12, 3);
            $table->string('unit')->default('kg');
            $table->string('reference_type')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->timestamp('occurred_at')->nullable();
            $table->date('expiry_date')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['product_id', 'store_id']);
            $table->index(['lot_id']);
            $table->index(['manufacturing_batch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
