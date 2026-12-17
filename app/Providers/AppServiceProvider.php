<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // En développement : signale le chargement paresseux d'une relation dans une boucle (problème N+1)
        Model::preventLazyLoading(! $this->app->isProduction());
    }
}
