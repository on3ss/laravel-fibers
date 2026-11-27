<?php

declare(strict_types=1);

use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Route;
use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelProvider;

it('allows users authorized by the panel access callback', function (): void {
    config()->set('auth.guards.provider', config('auth.guards.web'));

    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')
                ->path('provider')
                ->middleware(['web'])
                ->authGuard('provider')
                ->canAccessUsing(
                    fn ($user): bool => $user->getAuthIdentifier() === 123,
                );
        }

        protected function authenticatedRoutes(): void
        {
            Route::get('/dashboard', fn () => 'Provider dashboard')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    $this->actingAs(new GenericUser(['id' => 123]), 'provider');

    $this->get('/provider/dashboard')
        ->assertOk()
        ->assertSeeText('Provider dashboard');
});

it('denies authenticated users who fail the panel access callback', function (): void {
    config()->set('auth.guards.provider', config('auth.guards.web'));

    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')
                ->path('provider')
                ->middleware(['web'])
                ->authGuard('provider')
                ->canAccessUsing(
                    fn ($user): bool => $user->getAuthIdentifier() === 123,
                );
        }

        protected function authenticatedRoutes(): void
        {
            Route::get('/dashboard', fn () => 'Provider dashboard')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    $this->actingAs(new GenericUser(['id' => 456]), 'provider');

    $this->get('/provider/dashboard')->assertForbidden();
});
