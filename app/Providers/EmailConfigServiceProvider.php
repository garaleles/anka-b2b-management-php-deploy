<?php

namespace App\Providers;

use App\Models\EmailConfig;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class EmailConfigServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Uygulama başladığında aktif email config'i Laravel mail config'ine yükle
        if (Schema::hasTable('email_configs')) {
            try {
                $activeConfig = EmailConfig::where('is_active', true)->first();
                
                if ($activeConfig) {
                    $activeConfig->updateLaravelMailConfig();
                    
                    \Log::info('EmailConfigServiceProvider: Aktif email config Laravel mail config\'ine yüklendi', [
                        'config_id' => $activeConfig->id,
                        'host' => $activeConfig->host,
                        'from_address' => $activeConfig->from_address
                    ]);
                }
            } catch (\Exception $e) {
                \Log::warning('EmailConfigServiceProvider: Email config yüklenirken hata oluştu', [
                    'error' => $e->getMessage()
                ]);
            }
        }
    }
}
