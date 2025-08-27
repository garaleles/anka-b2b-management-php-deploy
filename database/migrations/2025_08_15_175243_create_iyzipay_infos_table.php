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
        Schema::create('iyzipay_infos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Configuration name
            $table->string('name', 100);
            
            // API credentials (encrypted)
            $table->string('api_key', 500);
            $table->string('secret_key', 500);
            
            // API settings
            $table->string('base_url')->default('https://sandbox-api.iyzipay.com');
            $table->integer('installment')->default(1);
            $table->boolean('is_test_mode')->default(true);
            $table->string('currency', 10)->default('TRY');
            
            // Status
            $table->boolean('is_active')->default(true);
            
            // Installment options (JSON)
            $table->json('installment_options')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('is_active');
            $table->index('is_test_mode');
            $table->index('currency');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('iyzipay_infos');
    }
};
