<?php

namespace App\Providers;

use App\Services\IyzipayInfoService;
use App\Services\OrdersService;
use App\Services\CartService;
use App\Services\EncryptionService;
use Illuminate\Support\ServiceProvider;

class IyzipayServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(IyzipayInfoService::class, function ($app) {
            return new IyzipayInfoService(
                $app->make(OrdersService::class),
                $app->make(CartService::class),
                $app->make(EncryptionService::class)
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
