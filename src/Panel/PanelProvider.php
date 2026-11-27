<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use On3ss\Fibers\Panel\Middleware\EnsurePanelAccess;
use On3ss\Fibers\Panel\Middleware\SetPanelContext;

abstract class PanelProvider extends ServiceProvider
{
    abstract public function panel(): Panel;

    public function boot(): void
    {
        $panel = $this->panel();

        $this->app
            ->make(PanelRegistry::class)
            ->register($panel);

        Route::middleware($panel->getMiddleware())
            ->prefix($panel->getPath())
            ->name($panel->id().'.')
            ->group(function (): void {
                $this->routes();
            });

        $routeGroup = Route::middleware([
            SetPanelContext::class.':'.$panel->id(),
            ...$panel->getMiddleware(),
        ])
            ->prefix($panel->getPath())
            ->name($panel->id().'.');

        if ($panel->getDomain() !== null) {
            $routeGroup->domain($panel->getDomain());
        }

        $routeGroup->group(function () use ($panel): void {
            $this->routes();

            if ($panel->hasAuthentication()) {
                $authMiddleware = $panel->getAuthGuard() === null
                    ? 'auth'
                    : 'auth:'.$panel->getAuthGuard();

                Route::middleware([
                    $authMiddleware,
                    EnsurePanelAccess::class,
                ])->group(function (): void {
                    $this->authenticatedRoutes();
                });
            }
        });
    }

    /**
     * Register routes belonging to this panel.
     */
    protected function routes(): void
    {
        //
    }

    /**
     * Register authenticated routes belonging to this panel.
     */
    protected function authenticatedRoutes(): void
    {
        //
    }
}
