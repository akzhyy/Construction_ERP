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
        Schema::create('stock_transfers', function (Blueprint $table) {
        $table->id();

        $table->string('transfer_number')->unique();

        $table->foreignId('item_id')
            ->constrained('items')
            ->restrictOnDelete();

        $table->foreignId('from_warehouse_id')
            ->constrained('warehouses')
            ->restrictOnDelete();

        $table->foreignId('to_warehouse_id')
            ->constrained('warehouses')
            ->restrictOnDelete();

        $table->decimal('quantity', 12, 2);

        $table->date('transfer_date');

        $table->text('notes')->nullable();

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transfers');
    }
};
