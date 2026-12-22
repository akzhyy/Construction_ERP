<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            // Make client_id nullable (or drop it entirely — see down)
            if (Schema::hasColumn('purchase_orders', 'client_id')) {
                // If there's a foreign key, drop it first
                try {
                    $table->dropForeign(['client_id']);
                } catch (\Throwable $e) {
                    // ignore if no FK
                }
                $table->unsignedBigInteger('client_id')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            if (Schema::hasColumn('purchase_orders', 'client_id')) {
                $table->unsignedBigInteger('client_id')->nullable(false)->change();
            }
        });
    }
};