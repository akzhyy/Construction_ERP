<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            if (!Schema::hasColumn('projects', 'name')) {
                $table->string('name')->nullable()->after('id');
            }
            if (!Schema::hasColumn('projects', 'project_code')) {
                $table->string('project_code')->nullable()->unique()->after('name');
            }
            if (!Schema::hasColumn('projects', 'client_id')) {
                $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            }
            if (!Schema::hasColumn('projects', 'project_manager_id')) {
                $table->foreignId('project_manager_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('projects', 'start_date')) {
                $table->date('start_date')->nullable();
            }
            if (!Schema::hasColumn('projects', 'end_date')) {
                $table->date('end_date')->nullable();
            }
            if (!Schema::hasColumn('projects', 'budget')) {
                $table->decimal('budget', 14, 2)->nullable();
            }
            if (!Schema::hasColumn('projects', 'status')) {
                $table->string('status')->default('Planning');
            }
            if (!Schema::hasColumn('projects', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('projects', 'site_location')) {
                $table->string('site_location')->nullable();
            }
        });
    }

    public function down(): void
    {
        // Left empty intentionally — dropping columns could lose data.
    }
};