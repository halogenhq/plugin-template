<?php

namespace Halogen\Example;

use Halogen\AssetModule;
use Halogen\HookComponent;
use Halogen\Panel;
use Halogen\Plugin;
use Halogen\Schema\RenderHook;

/** The Example plugin. Its setters hold what an application decides for one panel. */
class Example implements Plugin
{
    public static function make(): self
    {
        return new self;
    }

    public function id(): string
    {
        return 'example';
    }

    // The version that the module's files were built for too.
    public function schema(): int
    {
        return 1;
    }

    public function register(Panel $panel): void
    {
        $panel
            ->renderHooks([HookComponent::make(RenderHook::SidebarNavEnd, 'ExampleNotice')])
            ->assetModules([
                AssetModule::embedded('example', __DIR__.'/../dist', 'example.js')
                    ->schema(1)
                    ->components(['ExampleNotice']),
            ]);
    }
}
