<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelProvider;

it('protects authenticated routes using the configured guard', function (): void {
    config()->set('auth.guards.provider', config('auth.guards.web'));

    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')
                ->path('provider')
                ->middleware(['web'])
                ->authGuard('provider');
        }

        protected function routes(): void
        {
            Route::get('/login', fn () => 'Provider login')
                ->name('login');
        }

        protected function authenticatedRoutes(): void
        {
            Route::get('/dashboard', fn () => 'Provider dashboard')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    $this->get('/provider/login')
        ->assertOk()
        ->assertSeeText('Provider login');

    $this->getJson('/provider/dashboard')
        ->assertUnauthorized();

    expect(Route::has('provider.dashboard'))->toBeTrue();
});

it('does not register authenticated routes without an auth guard', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('public')->path('public');
        }

        protected function authenticatedRoutes(): void
        {
            Route::get('/dashboard', fn () => 'Dashboard')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    expect(Route::has('public.dashboard'))->toBeFalse();
});
