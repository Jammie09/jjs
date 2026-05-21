<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('stock_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('inventory_item_id')->constrained();
        $table->foreignId('user_id')->constrained();
        $table->enum('action', ['sale', 'restock', 'adjustment', 'opening']);
        $table->decimal('quantity_before', 10, 2);
        $table->decimal('quantity_change', 10, 2); // negative for deductions
        $table->decimal('quantity_after', 10, 2);
        $table->nullableMorphs('reference'); // links to order, restock, etc.
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_logs');
    }
};
