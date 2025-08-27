<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CheckAdminUser extends Command
{
    protected $signature = 'admin:check';
    protected $description = 'Check admin users in database';

    public function handle()
    {
        $this->info('🔍 Admin kullanıcıları kontrol ediliyor...');
        
        $adminUsers = User::where('role', User::ROLE_ADMIN)->get(['email', 'name', 'lastname', 'created_at']);
        
        if ($adminUsers->count() > 0) {
            $this->info("✅ {$adminUsers->count()} admin kullanıcısı bulundu:");
            
            foreach ($adminUsers as $admin) {
                $this->line("  📧 {$admin->email} - {$admin->name} {$admin->lastname} (Oluşturulma: {$admin->created_at})");
            }
        } else {
            $this->warn('⚠️  Hiç admin kullanıcısı bulunamadı!');
        }
        
        return 0;
    }
}
