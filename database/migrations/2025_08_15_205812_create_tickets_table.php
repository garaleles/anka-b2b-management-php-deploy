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
        Schema::create('tickets', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 100);
            $table->string('content', 2000);
            $table->uuid('user_id');
            $table->enum('status', ['açık', 'işlemde', 'çözüldü', 'kapatıldı'])->default('açık');
            $table->enum('priority', ['düşük', 'normal', 'yüksek', 'acil'])->default('normal');
            $table->enum('category', ['teknik', 'sipariş', 'ödeme', 'iade', 'diğer'])->default('diğer');
            $table->json('images')->nullable();
            $table->json('documents')->nullable();
            $table->timestamp('last_response_date')->useCurrent();
            $table->uuid('last_response_by_id')->nullable();
            $table->boolean('is_admin_responded')->default(false);
            $table->timestamp('closed_at')->nullable();
            $table->timestamp('solved_at')->nullable();
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('last_response_by_id')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index(['user_id', 'status']);
            $table->index(['status', 'priority']);
            $table->index(['category', 'status']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
