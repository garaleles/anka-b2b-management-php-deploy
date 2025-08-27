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
        Schema::create('addresses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Address identification
            $table->string('address_name', 100);
            
            // Contact person (optional)
            $table->string('name', 50)->nullable();
            $table->string('lastname', 50)->nullable();
            $table->string('phone', 20)->nullable();
            
            // Address details
            $table->string('address', 500);
            $table->string('district', 100);
            $table->string('city', 100);
            $table->string('postal_code', 20)->nullable();
            
            // Default address flag
            $table->boolean('is_default')->default(false);
            
            // Foreign key to users
            $table->uuid('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('is_default');
            $table->index(['user_id', 'is_default']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
