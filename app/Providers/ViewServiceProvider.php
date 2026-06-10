<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Services\ServiceService;
use App\Services\TechnologyService;

class ViewServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ServiceService::class, fn() => new ServiceService());
        $this->app->singleton(TechnologyService::class, fn() => new TechnologyService());
    }

    public function boot(): void
    {
        $serviceService = $this->app->make(ServiceService::class);

        View::composer('Visitor.menu.menu', function ($view) use ($serviceService) {
            $view->with([
                'headerServices' => $serviceService->getActiveServices(),
            ]);
        });
    }
}
