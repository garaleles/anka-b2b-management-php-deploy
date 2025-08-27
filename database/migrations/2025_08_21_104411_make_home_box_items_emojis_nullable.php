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
        Schema::table('home_box_items', function (Blueprint $table) {
            $table->string('emoji1', 10)->nullable()->default(null)->change();
            $table->string('emoji2', 10)->nullable()->default(null)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('home_box_items', function (Blueprint $table) {
            $table->string('emoji1', 10)->default('😊')->change();
            $table->string('emoji2', 10)->default('🌟')->change();
        });
    }
};
