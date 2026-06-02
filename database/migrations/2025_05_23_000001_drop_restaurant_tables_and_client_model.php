<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop the orphaned restaurant_tables table (RestaurantTable model removed)
        Schema::dropIfExists('restaurant_tables');
    }

    public function down(): void
    {
        // Recreate minimal structure if rolled back
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('capacity')->default(4);
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });
    }
};
