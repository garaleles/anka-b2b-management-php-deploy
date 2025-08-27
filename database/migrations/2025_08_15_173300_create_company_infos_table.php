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
        Schema::create('company_info', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Basic company information
            $table->string('name');
            $table->text('address')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('email')->nullable();
            $table->string('tax_office')->nullable();
            $table->string('tax_number', 50)->nullable();
            
            // Location and maps
            $table->string('google_maps_api_key', 500)->nullable();
            $table->decimal('location_lat', 10, 6)->nullable();
            $table->decimal('location_lng', 10, 6)->nullable();
            
            // Bank 1 information
            $table->string('bank1_name')->nullable();
            $table->string('bank1_account_holder')->nullable();
            $table->string('bank1_account_number', 100)->nullable();
            $table->string('bank1_iban', 50)->nullable();
            
            // Bank 2 information
            $table->string('bank2_name')->nullable();
            $table->string('bank2_account_holder')->nullable();
            $table->string('bank2_account_number', 100)->nullable();
            $table->string('bank2_iban', 50)->nullable();
            
            // Social media links
            $table->string('whatsapp')->nullable();
            $table->string('facebook')->nullable();
            $table->string('twitter')->nullable();
            $table->string('instagram')->nullable();
            $table->string('youtube')->nullable();
            $table->string('linkedin')->nullable();
            
            // Content information
            $table->text('footer_text')->nullable();
            $table->text('about')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            
            // Logo information
            $table->string('logo_public_id')->nullable();
            $table->string('logo_url', 500)->default('/assets/images/noImage.png');
            
            // Favicon information
            $table->string('favicon_public_id')->nullable();
            $table->string('favicon_url', 500)->nullable();
            
            // E-commerce settings
            $table->boolean('vat_included')->default(false)->comment('KDV dahil/hariç seçimi - true: dahil, false: hariç');
            $table->decimal('free_shipping_limit', 10, 2)->default(0)->comment('Ücretsiz kargo için minimum alışveriş tutarı');
            $table->decimal('shipping_cost', 10, 2)->default(0)->comment('Kargo ücreti');
            
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('email');
            $table->index('tax_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_info');
    }
};
