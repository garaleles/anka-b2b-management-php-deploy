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
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Company information
            $table->string('companyname', 100)->nullable();
            
            // Personal information
            $table->string('name', 50);
            $table->string('lastname', 50);
            
            // Tax information
            $table->string('taxoffice', 50)->nullable();
            $table->string('taxnumber', 11)->nullable();
            
            // User type and role
            $table->enum('type', ['individual', 'corporate'])->default('corporate');
            $table->enum('role', ['user', 'admin'])->default('user');
            
            // Contact information
            $table->string('email')->unique();
            $table->string('password');
            $table->string('phone')->nullable();
            
            // Profile picture (JSON)
            $table->json('profile_pic')->nullable();
            
            // Email verification
            $table->string('verification_token')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            
            // Password reset
            $table->string('password_token', 255)->nullable();
            $table->timestamp('password_token_expiration_date')->nullable();
            
            // Refresh token (hidden)
            $table->string('hashed_refresh_token', 255)->nullable();
            
            // Laravel defaults
            $table->rememberToken();
            $table->timestamps();
            
            // Indexes
            $table->index('email');
            $table->index('type');
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
