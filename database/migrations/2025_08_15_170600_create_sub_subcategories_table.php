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
        Schema::create('sub_subcategories', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Sub-subcategory information
            $table->string('name', 50);
            $table->string('slug');
            $table->text('description')->nullable();
            
            // Image (JSON)
            $table->json('image')->nullable();
            
            // Status and ordering
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            
            // Foreign key to subcategories
            $table->uuid('subcategory_id');
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
            
            // Audit fields
            $table->uuid('created_by_id')->nullable();
            $table->foreign('created_by_id')->references('id')->on('users')->onDelete('set null');
            
            $table->uuid('updated_by_id')->nullable();
            $table->foreign('updated_by_id')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('slug');
            $table->index('subcategory_id');
            $table->index('is_active');
            $table->index('order');
            $table->index(['subcategory_id', 'slug']);
            $table->index(['subcategory_id', 'is_active', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_subcategories');
    }
};
