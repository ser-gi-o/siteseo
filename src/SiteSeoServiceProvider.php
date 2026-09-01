<?php

namespace Srg\SiteSeo;

use Illuminate\Support\ServiceProvider;

class SiteSeoServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/config/siteseo.php', 'siteseo');
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        // migrations
        $this->loadMigrationsFrom(__DIR__.'/migrations');

        // admin routes
        $this->loadRoutesFrom(__DIR__.'/routes.php');

        // admin views
        $this->loadViewsFrom(__DIR__.'/views', 'siteseo');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/config/siteseo.php' => config_path('siteseo.php'),
            ], 'siteseo-config');
        }
    }
}
