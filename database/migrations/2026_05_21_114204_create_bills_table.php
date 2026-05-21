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
    Schema::create('bills', function (Blueprint $table) {
        $table->id();
        $table->foreignId('restaurant_table_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
        $table->foreignId('opened_by')->constrained('users');
        $table->foreignId('closed_by')->nullable()->constrained('users');
        $table->enum('status', ['open', 'partially_paid', 'settled', 'force_closed'])->default('open');
        $table->enum('closure_type', ['settled', 'manager_override'])->nullable();
        $table->decimal('total_amount', 10, 2)->default(0);
        $table->decimal('amount_paid', 10, 2)->default(0);
        $table->decimal('balance_due', 10, 2)->default(0);
        $table->text('notes')->nullable();
        $table->timestamp('closed_at')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
