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
        Schema::create('refund_transactions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Foreign key to orders
            $table->uuid('order_id');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            
            // Refund identification
            $table->string('refund_number')->unique();
            
            // Refund type and method
            $table->enum('refund_type', ['full', 'partial', 'cancellation']);
            $table->enum('refund_method', ['credit_card', 'bank_transfer']);
            $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
            
            // Amount
            $table->decimal('amount', 10, 2);
            
            // Payment information
            $table->string('payment_id')->nullable();
            
            // Bank transfer information
            $table->string('iban', 26)->nullable();
            $table->string('account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_holder')->nullable();
            $table->string('receipt_number')->nullable();
            $table->date('transfer_date')->nullable();
            
            // Notes and reason
            $table->text('reason')->nullable();
            $table->text('admin_notes')->nullable();
            
            // Processing timestamps
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('order_id');
            $table->index('refund_number');
            $table->index('status');
            $table->index('refund_type');
            $table->index(['order_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('refund_transactions');
    }
};
