<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use On3ss\Fibers\Panel\Middleware\SetPanelContext;
use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelProvider;
use On3ss\Fibers\Panel\PanelRegistry;

/**
 * Find a route by its registered name without relying on
 * the route collection's cached name lookup.
 */
function findPanelRoute(string $name): ?Illuminate\Routing\Route
{
    return collect(Route::getRoutes()->getRoutes())
        ->first(
            fn (Illuminate\Routing\Route $route): bool => $route->getName() === $name,
        );
}

it('registers a panel through a panel provider', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->middleware(['web'])
                ->authGuard('web');
        }
    };

    app()->register($provider);

    $registered = app(PanelRegistry::class)->get('admin');

    expect($registered->id())->toBe('admin')
        ->and($registered->getPath())->toBe('admin')
        ->and($registered->getMiddleware())->toBe(['web'])
        ->and($registered->getAuthGuard())->toBe('web');
});

it('registers public routes exactly once with panel context middleware', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public int $routeRegistrations = 0;

        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->middleware(['web']);
        }

        protected function routes(): void
        {
            $this->routeRegistrations++;

            Route::get('/status', fn () => 'Admin status')
                ->name('status');
        }
    };

    app()->register($provider);

    $route = findPanelRoute('admin.status');

    expect($provider->routeRegistrations)->toBe(1)
        ->and($route)->not->toBeNull()
        ->and($route->uri())->toBe('admin/status')
        ->and($route->gatherMiddleware())
        ->toContain(SetPanelContext::class.':admin');
});

it('applies the configured domain to public panel routes', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->domain('admin.example.com')
                ->middleware(['web']);
        }

        protected function routes(): void
        {
            Route::get('/status', fn () => 'Admin status')
                ->name('status');
        }
    };

    app()->register($provider);

    $route = findPanelRoute('admin.status');

    expect($route)->not->toBeNull()
        ->and($route->getDomain())->toBe('admin.example.com');
});

it('registers authenticated routes exactly once', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public int $authenticatedRouteRegistrations = 0;

        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->middleware(['web'])
                ->authGuard('web');
        }

        protected function authenticatedRoutes(): void
        {
            $this->authenticatedRouteRegistrations++;

            Route::get('/dashboard', fn () => 'Dashboard')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    $route = findPanelRoute('admin.dashboard');

    expect($provider->authenticatedRouteRegistrations)->toBe(1)
        ->and($route)->not->toBeNull()
        ->and($route->uri())->toBe('admin/dashboard')
        ->and($route->gatherMiddleware())->toContain('auth:web');
});

it('rejects duplicate panel registration before registering routes', function (): void {
    $firstProvider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->middleware(['web']);
        }

        protected function routes(): void
        {
            Route::get('/first', fn () => 'First')
                ->name('first');
        }
    };

    app()->register($firstProvider);

    $secondProvider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('another-path')
                ->middleware(['web']);
        }

        protected function routes(): void
        {
            Route::get('/second', fn () => 'Second')
                ->name('second');
        }
    };

    expect(fn () => app()->register($secondProvider))
        ->toThrow(InvalidArgumentException::class);

    $firstRoute = findPanelRoute('admin.first');
    $secondRoute = findPanelRoute('admin.second');

    expect($firstRoute)->not->toBeNull()
        ->and($secondRoute)->toBeNull();
});
