<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'site_location')) {
                $table->string('site_location')->nullable()->after('description');
            }
            if (!Schema::hasColumn('projects', 'project_code')) {
                $table->string('project_code')->nullable()->unique()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'site_location')) {
                $table->dropColumn('site_location');
            }
            if (Schema::hasColumn('projects', 'project_code')) {
                $table->dropColumn('project_code');
            }
        });
    }
};