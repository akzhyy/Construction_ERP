<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('percentage', 5, 2)->default(0);
            $table->decimal('amount', 14, 2)->default(0);
            $table->date('due_date')->nullable();
            $table->date('completed_at')->nullable();
            $table->date('approved_at')->nullable();
            $table->date('invoiced_at')->nullable();
            $table->date('paid_at')->nullable();
            $table->enum('status', ['Pending','In Progress','Completed','Approved','Invoiced','Paid','Overdue'])->default('Pending');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_milestones');
    }
};