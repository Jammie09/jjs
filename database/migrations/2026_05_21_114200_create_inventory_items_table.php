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
    Schema::create('inventory_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId('inventory_category_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->decimal('quantity_on_hand', 10, 2)->default(0);
        $table->decimal('reorder_level', 10, 2)->default(5);
        $table->string('unit')->default('bottle'); // bottle | glass | can | kg | plate
        $table->boolean('track_stock')->default(true);
        $table->boolean('is_available')->default(true);
        $table->string('image')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_items');
    }
};
