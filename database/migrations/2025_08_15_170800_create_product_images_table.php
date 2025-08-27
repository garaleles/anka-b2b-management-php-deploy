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
        Schema::create('product_images', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Foreign key to products
            $table->uuid('product_id');
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            
            // Image information
            $table->string('public_id')->nullable(); // For cloud storage (Cloudinary, etc.)
            $table->string('url');
            $table->integer('order')->default(0);
            $table->boolean('is_main')->default(false);
            
            $table->timestamps();
            
            // Indexes
            $table->index('product_id');
            $table->index('order');
            $table->index('is_main');
            $table->index(['product_id', 'order']);
            $table->index(['product_id', 'is_main']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_images');
    }
};
