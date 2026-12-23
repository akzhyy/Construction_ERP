<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Legacy columns from old schema that should be nullable now
        $columns = [
            'project_name',
            'expected_completion_date',
            // add any other legacy columns listed from Step 1
        ];

        Schema::table('projects', function (Blueprint $table) use ($columns) {
            foreach ($columns as $col) {
                if (Schema::hasColumn('projects', $col)) {
                    $table->string($col)->nullable()->change();
                }
            }
        });
    }

    public function down(): void
    {
        // No-op (keeps data safe)
    }
};