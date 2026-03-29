<?php

namespace LvlupDev\AgentEditablePrompts\Tests;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Middleware as InertiaMiddleware;
use LvlupDev\AgentEditablePrompts\AgentEditablePromptsServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    use RefreshDatabase;

    /**
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            AgentEditablePromptsServiceProvider::class,
        ];
    }

    /**
     * @param  \Illuminate\Foundation\Application  $app
     */
    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('agent-editable-prompts.register_routes', true);
        $app['config']->set('agent-editable-prompts.middleware', ['web']);
        $app['config']->set('agent-editable-prompts.route_prefix', '');
        $app['config']->set('agent-editable-prompts.route_name_prefix', '');

        $app['view']->addLocation(dirname(__DIR__).'/tests/stubs/views');

        $app->afterResolving(Kernel::class, function (Kernel $kernel): void {
            $kernel->pushMiddleware(InertiaMiddleware::class);
        });
    }
}
