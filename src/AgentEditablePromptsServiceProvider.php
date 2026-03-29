<?php

namespace LvlupDev\AgentEditablePrompts;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use LvlupDev\AgentEditablePrompts\Services\AgentPromptService;

class AgentEditablePromptsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/agent-editable-prompts.php', 'agent-editable-prompts');

        $this->app->singleton(AgentPromptService::class, function () {
            return new AgentPromptService;
        });
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if (config('agent-editable-prompts.register_routes', true)) {
            $middleware = config('agent-editable-prompts.middleware', ['web']);
            $prefix = trim((string) config('agent-editable-prompts.route_prefix', ''), '/');
            $namePrefix = (string) config('agent-editable-prompts.route_name_prefix', '');

            $registrar = Route::middleware($middleware);

            if ($prefix !== '') {
                $registrar = $registrar->prefix($prefix);
            }

            if ($namePrefix !== '') {
                $registrar = $registrar->name($namePrefix);
            }

            $registrar->group(__DIR__.'/../routes/inertia.php');
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/agent-editable-prompts.php' => config_path('agent-editable-prompts.php'),
            ], 'agent-editable-prompts-config');

            $this->publishes([
                __DIR__.'/../resources/js/Pages/Vendor/AgentPrompts' => resource_path('js/Pages/Vendor/AgentPrompts'),
            ], 'agent-prompts-vue');
        }
    }
}
