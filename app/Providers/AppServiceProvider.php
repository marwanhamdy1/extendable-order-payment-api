<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\UserAuthenticationInterface;
use App\Repositories\UserAuthenticationRepository;
use App\Services\JwtService;
use App\Contracts\OrderOperationInterface;
use App\Repositories\OrderOperationRepository;
use App\Contracts\PaymentInterface;
use App\Repositories\PaymentRepository;
use App\Services\OrderOperationServices;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
            $this->app->singleton(JwtService::class);

            $this->app->bind(
                UserAuthenticationInterface::class,
                UserAuthenticationRepository::class
            );

            $this->app->bind(
                OrderOperationInterface::class,
                OrderOperationRepository::class
            );

            $this->app->bind(
                PaymentInterface::class,
                PaymentRepository::class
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
