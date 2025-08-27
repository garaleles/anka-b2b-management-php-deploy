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
        Schema::create('products', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Product identification
            $table->string('product_code', 100)->unique();
            $table->string('barcode')->unique()->nullable();
            $table->string('name', 200);
            $table->string('slug')->unique();
            
            // Material reference (optional)
            $table->uuid('material_id')->nullable();
            
            // Ratings and reviews
            $table->decimal('ratings', 3, 2)->default(0.00);
            $table->integer('num_of_reviews')->default(0);
            
            // Product details
            $table->text('features')->nullable();
            $table->text('description')->nullable();
            
            // Category relationships
            $table->uuid('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            
            $table->uuid('subcategory_id')->nullable();
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('set null');
            
            $table->uuid('sub_subcategory_id')->nullable();
            $table->foreign('sub_subcategory_id')->references('id')->on('sub_subcategories')->onDelete('set null');
            
            // Brand relationship
            $table->uuid('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');
            
            // Unit relationship
            $table->uuid('unit_id');
            $table->foreign('unit_id')->references('id')->on('units')->onDelete('cascade');
            
            // Product specifications
            $table->json('color')->nullable();
            $table->decimal('volume', 10, 2)->nullable();
            $table->string('packaging')->nullable();
            $table->integer('items_per_package')->default(1);
            
            // Pricing
            $table->decimal('price', 10, 2);
            $table->decimal('tax_rate', 5, 2)->default(20.00);
            
            // Images
            $table->integer('main_image')->default(0);
            
            // Inventory
            $table->integer('stock')->default(0);
            $table->integer('sold_quantity')->default(0);
            $table->integer('low_stock_threshold')->default(10);
            
            // Status flags
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            
            // Tags (JSON array)
            $table->json('tags')->nullable();
            
            // Audit fields
            $table->uuid('created_by_id')->nullable();
            $table->foreign('created_by_id')->references('id')->on('users')->onDelete('set null');
            
            $table->uuid('updated_by_id')->nullable();
            $table->foreign('updated_by_id')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
            
            // Indexes
            $table->index('product_code');
            $table->index('barcode');
            $table->index('slug');
            $table->index('category_id');
            $table->index('subcategory_id');
            $table->index('sub_subcategory_id');
            $table->index('brand_id');
            $table->index('unit_id');
            $table->index('is_active');
            $table->index('is_featured');
            $table->index('stock');
            $table->index(['category_id', 'is_active']);
            $table->index(['brand_id', 'is_active']);
            $table->fullText(['name', 'description', 'features']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
