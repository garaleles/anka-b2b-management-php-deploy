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
        Schema::create('downloadable_files', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // File information
            $table->string('title');
            $table->text('description')->nullable();
            
            // File category
            $table->enum('category', ['catalog', 'manual', 'price_list', 'other'])->default('other');
            
            // File storage information
            $table->string('file_path', 500);
            $table->string('original_file_name');
            $table->string('file_type', 100);
            $table->bigInteger('file_size');
            
            // Download tracking
            $table->integer('download_count')->default(0);
            
            // Visibility settings
            $table->boolean('is_public')->default(true);
            $table->boolean('show_in_header')->default(false);
            
            // Ordering
            $table->integer('order')->default(0);
            
            // Audit field
            $table->uuid('uploaded_by_id')->nullable();
            $table->foreign('uploaded_by_id')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
            
            // Indexes
            $table->index('category');
            $table->index('is_public');
            $table->index('show_in_header');
            $table->index('order');
            $table->index('download_count');
            $table->index('uploaded_by_id');
            $table->index(['category', 'is_public']);
            $table->index(['is_public', 'order']);
            $table->index(['show_in_header', 'order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('downloadable_files');
    }
};
