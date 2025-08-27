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
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('discount_01', 5, 2)->default(0)->after('tax_rate')->comment('İlk indirim oranı (%)');
            $table->decimal('discount_02', 5, 2)->default(0)->after('discount_01')->comment('İkinci indirim oranı (%)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['discount_01', 'discount_02']);
        });
    }
};
