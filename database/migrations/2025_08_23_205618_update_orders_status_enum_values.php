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
        // STATUS kolonunu VARCHAR olarak değiştir (EN UZUN STATUSLARA GÖRE)
        Schema::table('orders', function (Blueprint $table) {
            $table->string('status', 50)->default('bekliyor')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Geri dönerken enum'a çevir
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', [
                'bekliyor',
                'hazirlaniyor', 
                'kargolandi',
                'teslim_edildi',
                'iptal_edildi',
                'iade_edildi',
                'kismi_iade'
            ])->default('bekliyor')->change();
        });
    }
};
