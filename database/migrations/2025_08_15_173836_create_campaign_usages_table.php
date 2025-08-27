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
        Schema::create('campaign_usages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Foreign keys
            $table->uuid('campaign_id');
            $table->foreign('campaign_id')->references('id')->on('campaigns')->onDelete('cascade');
            
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->uuid('order_id')->nullable();
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
            
            // Usage timestamps
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamp('applied_at')->nullable();
            
            // Discount information
            $table->decimal('discount_rate', 5, 2)->default(0);
            $table->decimal('minimum_order_amount', 10, 2)->default(0);
            $table->decimal('discount_amount', 10, 2)->default(0);
            
            // Campaign snapshot (JSON)
            $table->json('campaign_snapshot')->nullable();
            
            // Status
            $table->enum('status', ['active', 'inactive', 'expired', 'used'])->default('active');
            
            $table->timestamps();
            
            // Note: Complex unique constraints will be handled at application level
            
            // Indexes
            $table->index('campaign_id');
            $table->index('user_id');
            $table->index('order_id');
            $table->index('status');
            $table->index('joined_at');
            $table->index('applied_at');
            $table->index(['campaign_id', 'user_id']);
            $table->index(['user_id', 'status']);
            $table->index(['campaign_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_usages');
    }
};
