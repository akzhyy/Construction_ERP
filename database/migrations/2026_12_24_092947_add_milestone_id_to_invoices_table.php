<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (!Schema::hasColumn('invoices', 'milestone_id')) {
                $table->foreignId('milestone_id')
                      ->nullable()
                      ->after('project_id')
                      ->constrained('project_milestones')
                      ->nullOnDelete();
            }
            if (!Schema::hasColumn('invoices', 'paid_amount')) {
                $table->decimal('paid_amount', 14, 2)->default(0)->after('amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            if (Schema::hasColumn('invoices', 'milestone_id')) {
                $table->dropForeign(['milestone_id']);
                $table->dropColumn('milestone_id');
            }
            if (Schema::hasColumn('invoices', 'paid_amount')) {
                $table->dropColumn('paid_amount');
            }
        });
    }
};