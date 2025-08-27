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
        Schema::create('units', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Unit information
            $table->string('name', 50)->unique();
            $table->string('slug')->unique();
            $table->string('abbreviation', 10)->unique();
            $table->text('description')->nullable();
            
            // Unit type
            $table->enum('type', [
                'adet',
                'ağırlık',
                'hacim',
                'uzunluk',
                'alan',
                'paket',
                'koli',
                'düzine',
                'kutu',
                'set',
                'diğer'
            ])->default('adet');
            
            // Unit conversion (self-referencing)
            $table->uuid('base_unit_id')->nullable();
            $table->foreign('base_unit_id')->references('id')->on('units')->onDelete('set null');
            
            $table->decimal('conversion_factor', 15, 6)->default(1.000000);
            
            // Status and ordering
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            
            // Icon for UI
            $table->string('icon')->default('box');
            
            // Audit fields
            $table->uuid('created_by_id')->nullable();
            $table->foreign('created_by_id')->references('id')->on('users')->onDelete('set null');
            
            $table->uuid('updated_by_id')->nullable();
            $table->foreign('updated_by_id')->references('id')->on('users')->onDelete('set null');
            
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('slug');
            $table->index('abbreviation');
            $table->index('type');
            $table->index('base_unit_id');
            $table->index('is_active');
            $table->index('order');
            $table->index(['type', 'is_active']);
            $table->index(['base_unit_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};
