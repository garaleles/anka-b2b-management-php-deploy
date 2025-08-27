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
        // Tutarsız status değerlerini düzelt
        DB::table('orders')->where('status', 'hazırlanıyor')->update(['status' => 'hazirlaniyor']);
        DB::table('orders')->where('status', 'kargolandı')->update(['status' => 'kargolandi']);
        DB::table('orders')->where('status', 'teslim edildi')->update(['status' => 'teslim_edildi']);
        DB::table('orders')->where('status', 'iptal edildi')->update(['status' => 'iptal_edildi']);
        DB::table('orders')->where('status', 'iade edildi')->update(['status' => 'iade_edildi']);
        DB::table('orders')->where('status', 'kısmi iade')->update(['status' => 'kismi_iade']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Geri alma işlemi
        DB::table('orders')->where('status', 'hazirlaniyor')->update(['status' => 'hazırlanıyor']);
        DB::table('orders')->where('status', 'kargolandi')->update(['status' => 'kargolandı']);
        DB::table('orders')->where('status', 'teslim_edildi')->update(['status' => 'teslim edildi']);
        DB::table('orders')->where('status', 'iptal_edildi')->update(['status' => 'iptal edildi']);
        DB::table('orders')->where('status', 'iade_edildi')->update(['status' => 'iade edildi']);
        DB::table('orders')->where('status', 'kismi_iade')->update(['status' => 'kısmi iade']);
    }
};
