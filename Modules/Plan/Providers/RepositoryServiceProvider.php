<?php

namespace Modules\Plan\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Modules\Plan\Service\Interface\PlanServiceInterface;
use Modules\Plan\Service\PlanService;
namespace Modules\Plan\Providers;

use Illuminate\Support\Facades\File;
use Illuminate\Support\ServiceProvider;
use Modules\Plan\Service\Interface\PlanServiceInterface;
use Modules\Plan\Service\PlanService;

use Modules\Plan\Repository\PlanRepositoryInterface;
use Modules\Plan\Repositories\PlanRepository;


use Modules\Plan\Service\Interface\SubscriptionServiceInterface;
use Modules\Plan\Service\SubscriptionService;

use Modules\Plan\Repository\SubscriptionRepositoryInterface;
use Modules\Plan\Repositories\SubscriptionRepository;



class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        // Binding Interfaces to Implementations
        $this->app->bind(PlanRepositoryInterface::class, PlanRepository::class);
        $this->app->bind(PlanServiceInterface::class, PlanService::class);
        $this->app->bind(SubscriptionRepositoryInterface::class, SubscriptionRepository::class);
        $this->app->bind(SubscriptionServiceInterface::class, SubscriptionService::class);
       
    }

    /**
     * Get the services provided by the provider.
     *
     * @return array
     */
    public function provides()
    {
        return [];
    }
}
