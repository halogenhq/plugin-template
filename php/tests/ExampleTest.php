<?php

namespace Halogen\Example\Tests;

class ExampleTest extends TestCase
{
    // The panel boots with the plugin, whose components get the props that their schemas describe.
    public function test_the_plugin_conforms(): void
    {
        $this->assertPluginConforms('example', dirname(__DIR__).'/resources/js/halogen');
    }

    public function test_the_panel_serves_the_module(): void
    {
        $this->get('/vendor/example/example.js')->assertOk();
    }
}
