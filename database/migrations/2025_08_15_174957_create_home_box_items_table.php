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
        Schema::create('home_box_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Content
            $table->string('title', 200);
            $table->text('description')->nullable();
            
            // Image (JSON)
            $table->json('image')->nullable();
            
            // Link
            $table->string('link', 500)->nullable();
            
            // Display settings
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            
            // Emojis
            $table->string('emoji1', 10)->default('😊');
            $table->string('emoji2', 10)->default('🌟');
            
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
        Schema::dropIfExists('home_box_items');
    }
};
