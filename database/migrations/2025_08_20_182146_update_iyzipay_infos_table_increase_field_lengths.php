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
        Schema::table('iyzipay_infos', function (Blueprint $table) {
            // Encrypted fields need much more space - increase to TEXT
            $table->text('api_key')->change();
            $table->text('secret_key')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('iyzipay_infos', function (Blueprint $table) {
            $table->string('api_key', 500)->change();
            $table->string('secret_key', 500)->change();
        });
    }
};
