<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            \App\Modules\Auth\Repositories\Contracts\UserRepositoryInterface::class,
            \App\Modules\Auth\Repositories\EloquentUserRepository::class,
        );

        $this->app->bind(
            \App\Modules\Billing\Repositories\Contracts\PlanRepositoryInterface::class,
            \App\Modules\Billing\Repositories\EloquentPlanRepository::class,
        );

        $this->app->bind(
            \App\Modules\Billing\Repositories\Contracts\SubscriptionRepositoryInterface::class,
            \App\Modules\Billing\Repositories\EloquentSubscriptionRepository::class,
        );
    }

    public function boot(): void
    {
        //
    }
}