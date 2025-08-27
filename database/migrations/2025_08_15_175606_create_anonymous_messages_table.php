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
        Schema::create('anonymous_messages', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Contact information
            $table->string('name', 100);
            $table->string('email');
            $table->string('phone', 20)->nullable();
            
            // Message content
            $table->string('subject', 200);
            $table->text('message');
            
            // Status
            $table->enum('status', ['unread', 'read', 'replied', 'closed'])->default('unread');
            
            // Admin reply
            $table->text('admin_reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->uuid('replied_by')->nullable();
            $table->foreign('replied_by')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
            
            // Indexes
            $table->index('status');
            $table->index('email');
            $table->index('replied_by');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anonymous_messages');
    }
};
