<?php

declare(strict_types=1);

namespace On3ss\Fibers;

use Illuminate\Support\ServiceProvider;
use On3ss\Fibers\Panel\PanelContext;
use On3ss\Fibers\Panel\PanelManager;
use On3ss\Fibers\Panel\PanelRegistry;
use On3ss\Fibers\Panel\PanelUrlGenerator;

class FibersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/fibers.php',
            'fibers',
        );

        $this->app->singleton(PanelRegistry::class);
        $this->app->singleton(PanelManager::class);
        $this->app->singleton(PanelUrlGenerator::class);
        $this->app->scoped(PanelContext::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/fibers.php' => config_path('fibers.php'),
            ], 'fibers-config');
        }
    }
}
