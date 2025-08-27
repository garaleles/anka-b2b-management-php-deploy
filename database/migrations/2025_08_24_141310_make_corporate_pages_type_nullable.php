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
        Schema::table('corporate_pages', function (Blueprint $table) {
            // Modify type column to be nullable
            $table->enum('type', [
                'privacy_policy',
                'terms_of_service',
                'cookie_policy',
                'kvkk'
            ])->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('corporate_pages', function (Blueprint $table) {
            // Make type not nullable again
            $table->enum('type', [
                'privacy_policy',
                'terms_of_service',
                'cookie_policy',
                'kvkk'
            ])->nullable(false)->change();
        });
    }
};
