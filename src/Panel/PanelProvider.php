<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use Illuminate\Support\ServiceProvider;

abstract class PanelProvider extends ServiceProvider
{
    abstract public function panel(): Panel;

    public function register(): void
    {
        $this->app
            ->make(PanelRegistry::class)
            ->register($this->panel());
    }
}
