<?php

namespace App\Providers;
use App\Application\PlanningStore;
use App\Infrastructure\LaravelPlanningStore;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(PlanningStore::class, LaravelPlanningStore::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
