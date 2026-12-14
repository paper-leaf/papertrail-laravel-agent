<?php

namespace PaperLeaf\PaperTrailAgent\Providers;

use Illuminate\Support\ServiceProvider;

class PaperTrailAgentServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__ . '/../../config/papertrail-agent.php',
            'papertrail-agent',
        );
    }

    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../../routes/api.php');

        // Lumen has no config_path() and no vendor:publish command.
        if ($this->app->runningInConsole() && function_exists('config_path')) {
            $this->publishes([
                __DIR__ . '/../../config/papertrail-agent.php' => config_path('papertrail-agent.php'),
            ], 'papertrail-agent-config');
        }
    }
}
