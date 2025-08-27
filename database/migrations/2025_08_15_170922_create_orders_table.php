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
        Schema::create('orders', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Order identification
            $table->string('order_number')->unique();
            
            // Foreign key to users
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            // Shipping information (JSON)
            $table->json('shipping_address');
            
            // Payment information
            $table->enum('payment_method', ['kredi_karti', 'havale', 'cari_hesap']);
            $table->json('payment_result')->nullable();
            
            // Pricing
            $table->decimal('tax_price', 10, 2)->default(0.00);
            $table->decimal('shipping_price', 10, 2)->default(0.00);
            $table->decimal('subtotal', 10, 2)->default(0.00);
            $table->decimal('total', 10, 2)->default(0.00);
            
            // Order status
            $table->enum('status', [
                'bekliyor',
                'hazırlanıyor', 
                'kargolandı',
                'teslim edildi',
                'iptal edildi',
                'iade edildi',
                'kısmi iade'
            ])->default('bekliyor');
            
            // Payment status
            $table->boolean('is_paid')->default(false);
            $table->timestamp('paid_at')->nullable();
            
            // Delivery status
            $table->boolean('is_delivered')->default(false);
            $table->timestamp('delivered_at')->nullable();
            
            // Additional information
            $table->text('notes')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('cargo_company')->nullable();
            $table->string('invoice_number')->nullable();
            
            // Return information
            $table->text('return_reason')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->decimal('refund_amount', 10, 2)->nullable();
            $table->timestamp('refunded_at')->nullable();
            
            // Soft delete
            $table->boolean('is_deleted')->default(false);
            $table->timestamp('deleted_at')->nullable();
            $table->string('delete_reason')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('order_number');
            $table->index('status');
            $table->index('is_paid');
            $table->index('is_delivered');
            $table->index('is_deleted');
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
