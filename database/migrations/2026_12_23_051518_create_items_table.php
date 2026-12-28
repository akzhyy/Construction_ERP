
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->string('item_code')->unique();
            $table->string('name');

            $table->foreignId('category_id')
                  ->constrained('item_categories')
                  ->restrictOnDelete();

            $table->string('unit');
            $table->decimal('default_rate', 12, 2)->default(0);
            $table->decimal('minimum_stock', 12, 2)->default(0);

            $table->string('hsn_code')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
