<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Önce sütunu değiştir
            $table->string('payment_method', 20)->change();
        });
        
        // Sonra enum constraint'i ekle
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('kredi_karti', 'havale', 'cari_hesap')");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN payment_method ENUM('kredi_karti', 'BANK_TRANSFER')");
    }
};
