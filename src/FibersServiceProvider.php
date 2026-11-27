<?php

declare(strict_types=1);

namespace On3ss\Fibers;

use Illuminate\Support\ServiceProvider;

class FibersServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/fibers.php',
            'fibers',
        );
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
