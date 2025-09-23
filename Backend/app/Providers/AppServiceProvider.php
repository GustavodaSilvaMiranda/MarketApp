<?php

namespace App\Providers;

use App\Services\ExternalApi\ExternalApiClient;
use App\Services\ExternalApi\ExternalApiService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(ExternalApiService::class, function ($app) {
            return new ExternalApiService(
                $app->make(ExternalApiClient::class)
            );
        });

        $this->app->singleton(ExternalApiClient::class, function ($app) {
            return new ExternalApiClient();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
