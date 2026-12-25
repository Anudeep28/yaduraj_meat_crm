<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lots', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->restrictOnDelete();
            $table->string('species')->nullable(); // beef | chicken | lamb | pork | ...
            $table->decimal('quantity_kg', 12, 3)->default(0);
            $table->timestamp('received_at')->nullable();
            $table->date('slaughter_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->string('status')->default('received'); // received | in_cutting | cut | in_manufacturing | completed | recalled
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lots');
    }
};
