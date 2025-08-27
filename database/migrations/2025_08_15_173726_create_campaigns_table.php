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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Basic campaign information
            $table->string('name', 100);
            $table->text('description');
            $table->string('code', 50)->unique()->nullable();
            
            // Date range
            $table->timestamp('start_date');
            $table->timestamp('end_date');
            
            // Status and limits
            $table->boolean('is_active')->default(false);
            $table->integer('usage_limit')->default(0);
            $table->integer('per_user_limit')->default(0);
            
            // Campaign configuration (JSON)
            $table->json('target_segment')->nullable(); // User segmentation
            $table->json('condition')->nullable(); // Campaign conditions
            $table->json('reward'); // Reward configuration
            $table->json('image')->nullable(); // Campaign image
            
            // Display settings
            $table->integer('priority')->default(0);
            $table->boolean('show_on_homepage')->default(false);
            $table->boolean('show_on_product_page')->default(false);
            $table->boolean('show_on_cart_page')->default(false);
            
            // A/B Testing
            $table->json('ab_test')->nullable();
            
            // Statistics
            $table->json('stats')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('code');
            $table->index('is_active');
            $table->index('start_date');
            $table->index('end_date');
            $table->index('priority');
            $table->index(['is_active', 'start_date', 'end_date']);
            $table->index(['show_on_homepage', 'is_active']);
            $table->index(['show_on_product_page', 'is_active']);
            $table->index(['show_on_cart_page', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
