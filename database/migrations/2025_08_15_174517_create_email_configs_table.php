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
        Schema::create('email_configs', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Configuration Name
            $table->string('name');
            
            // SMTP Configuration
            $table->string('host');
            $table->integer('port');
            $table->boolean('secure')->default(false);
            $table->string('user');
            $table->text('password'); // Encrypted
            
            // Email From Configuration
            $table->string('from_name');
            $table->string('from_address');
            
            // Application URLs
            $table->string('frontend_url')->nullable();
            $table->string('admin_notification_email')->nullable();
            
            // Status
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // Indexes
            $table->index('is_active');
            $table->index('host');
            $table->index('from_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_configs');
    }
};
