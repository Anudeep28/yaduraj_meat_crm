<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->nullable()->constrained('stores')->nullOnDelete(); // null = plant
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('type'); // wastage | spoilage | damage | count_increase | count_decrease | return
            $table->decimal('quantity_kg', 12, 3);
            $table->text('notes')->nullable();
            $table->timestamp('adjusted_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['store_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
