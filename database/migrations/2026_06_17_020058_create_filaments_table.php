<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('filaments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained('filament_categories')->onDelete('restrict');
            $table->foreignId('brand_id')->constrained('filament_brands')->onDelete('restrict');
            $table->foreignId('color_id')->constrained('filament_colors')->onDelete('restrict');
            $table->decimal('price', 12, 2);
            $table->integer('stock_quantity')->default(0);
            $table->integer('minimum_stock')->default(10);
            $table->string('weight'); // e.g., "1kg", "250g"
            $table->decimal('diameter', 4, 2); // e.g., 1.75, 3.0
            $table->string('print_temp_min'); // minimum print temperature
            $table->string('print_temp_max'); // maximum print temperature
            $table->string('bed_temp'); // bed temperature
            $table->text('image_path')->nullable();
            $table->enum('status', ['active', 'inactive', 'discontinued'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filaments');
    }
};
