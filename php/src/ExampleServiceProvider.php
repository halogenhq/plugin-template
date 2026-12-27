<?php

namespace Halogen\Example;

use Illuminate\Support\ServiceProvider;

class ExampleServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/example.php', 'example');
    }

    public function boot(): void
    {
        $this->publishes([__DIR__.'/../config/example.php' => config_path('example.php')], 'example-config');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
