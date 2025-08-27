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
        Schema::create('home_carousel_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Content
            $table->string('title', 200);
            $table->text('description');
            
            // Image (JSON)
            $table->json('image')->nullable();
            
            // Button
            $table->string('button_text', 100)->nullable();
            $table->string('button_url', 500)->nullable();
            
            // Styling
            $table->string('bg_color', 7)->nullable(); // Hex color code
            
            // Display settings
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // Indexes
            $table->index('is_active');
            $table->index('order');
            $table->index(['is_active', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_carousel_items');
    }
};
