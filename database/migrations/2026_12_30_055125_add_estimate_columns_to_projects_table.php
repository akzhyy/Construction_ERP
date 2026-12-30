<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'estimated_cost')) {
                $table->decimal('estimated_cost', 12, 2)->nullable()->after('budget');
            }
            if (!Schema::hasColumn('projects', 'estimated_materials')) {
                $table->json('estimated_materials')->nullable()->after('estimated_cost');
            }
            if (!Schema::hasColumn('projects', 'estimated_notes')) {
                $table->text('estimated_notes')->nullable()->after('estimated_materials');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['estimated_cost', 'estimated_materials', 'estimated_notes']);
        });
    }
};