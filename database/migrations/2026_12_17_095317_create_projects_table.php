
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Project information
            $table->string('project_code', 50)->unique();
            $table->string('project_name', 150);

            // Client and project manager
            $table->foreignId('client_id')
                ->constrained('clients')
                ->restrictOnDelete();

            $table->foreignId('project_manager_id')
                ->constrained('employees')
                ->restrictOnDelete();

            // Project dates
            $table->date('start_date');
            $table->date('expected_completion_date');
            $table->date('actual_completion_date')->nullable();

            // Project progress
            $table->decimal('progress_percentage', 5, 2)
                ->default(0);

            // Project status
            $table->string('status', 30)->default('Planning');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
