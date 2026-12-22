<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // create_purchase_orders_table
public function up(): void
{
    Schema::create('purchase_orders', function (Blueprint $table) {
        $table->id();
        $table->string('po_number')->unique();
        $table->foreignId('client_id')->constrained()->cascadeOnUpdate();
        $table->date('po_date');
        $table->date('expected_date')->nullable();
        $table->string('reference_no')->nullable();
        $table->enum('status', ['Draft','Pending','Approved','Received','Cancelled'])->default('Draft');
        $table->decimal('subtotal', 12, 2)->default(0);
        $table->decimal('tax_amount', 12, 2)->default(0);
        $table->decimal('discount', 12, 2)->default(0);
        $table->decimal('grand_total', 12, 2)->default(0);
        $table->text('notes')->nullable();
        $table->timestamps();
    });
}

};
