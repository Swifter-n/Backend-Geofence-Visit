<?php

namespace App\Providers;

use App\Repositories\ApiLogRepository;
use App\Repositories\Contracts\ApiLogRepositoryInterface;
use App\Repositories\Contracts\VehicleLocationRepositoryInterface;
use App\Repositories\VehicleLocationRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
         $this->app->bind(
            VehicleLocationRepositoryInterface::class,
            VehicleLocationRepository::class
        );

        $this->app->bind(
            ApiLogRepositoryInterface::class,
            ApiLogRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
