<?php

namespace Halogen\Example\Tests;

use Halogen\Example\ExampleServiceProvider;
use Halogen\HalogenServiceProvider;
use Halogen\Testing\InteractsWithPanels;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\ServiceProvider;
use Inertia\ServiceProvider as InertiaServiceProvider;
use Orchestra\Testbench\TestCase as Testbench;

/** Testbench's application with a panel that has the plugin. */
abstract class TestCase extends Testbench
{
    use InteractsWithPanels, RefreshDatabase;

    /** @return list<class-string<ServiceProvider>> */
    protected function getPackageProviders($app): array
    {
        return [
            InertiaServiceProvider::class,
            HalogenServiceProvider::class,
            ExampleServiceProvider::class,
            AdminPanelProvider::class,
        ];
    }
}
