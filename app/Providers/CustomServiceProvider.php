<?php

namespace App\Providers;

use App\Services\AdminBootstrapService;
use App\Services\CloudinaryService;
use App\Services\EmailService;
use App\Services\EncryptionService;
use Illuminate\Support\ServiceProvider;

class CustomServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(EncryptionService::class, function ($app) {
            return new EncryptionService();
        });

        $this->app->singleton(CloudinaryService::class, function ($app) {
            return new CloudinaryService();
        });

        $this->app->singleton(EmailService::class, function ($app) {
            return new EmailService($app->make(EncryptionService::class));
        });

        $this->app->singleton(AdminBootstrapService::class, function ($app) {
            return new AdminBootstrapService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Application başlatıldığında admin kontrolü yap (sadece web istekleri için)
        if (!app()->runningInConsole()) {
            $this->app->booted(function () {
                try {
                    $adminService = $this->app->make(AdminBootstrapService::class);
                    $adminService->initializeAdminOnBootstrap();
                } catch (\Exception $e) {
                    // Hata durumunda sessizce geç
                }
            });
        }
    }
}
