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
        Schema::dropIfExists('home_box_items');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('home_box_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('image')->nullable();
            $table->string('link')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('emoji1')->nullable();
            $table->string('emoji2')->nullable();
            $table->string('emoji3')->nullable();
            $table->string('emoji4')->nullable();
            $table->string('emoji5')->nullable();
            $table->timestamps();
            
            $table->index(['order', 'is_active']);
            $table->index('is_active');
        });
    }
};
