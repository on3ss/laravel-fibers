<?php

declare(strict_types=1);

use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Route;
use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelContext;
use On3ss\Fibers\Panel\PanelProvider;

it('resolves the authenticated user using the panel guard', function (): void {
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
            Route::get('/identity', function (PanelContext $context) {
                return [
                    'guard' => $context->guard()->check(),
                    'authenticated' => $context->check(),
                    'user_id' => $context->user()?->getAuthIdentifier(),
                ];
            })->name('identity');
        }
    };

    app()->register($provider);

    $user = new GenericUser([
        'id' => 123,
        'name' => 'Provider User',
    ]);

    $this->actingAs($user, 'provider');

    $this->getJson('/provider/identity')
        ->assertOk()
        ->assertJson([
            'guard' => true,
            'authenticated' => true,
            'user_id' => 123,
        ]);
});

it('returns no authenticated user when the panel guard is unauthenticated', function (): void {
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
            Route::get('/identity', function (PanelContext $context) {
                return [
                    'authenticated' => $context->check(),
                    'user_id' => $context->user()?->getAuthIdentifier(),
                ];
            })->name('identity');
        }
    };

    app()->register($provider);

    $this->getJson('/provider/identity')
        ->assertOk()
        ->assertJson([
            'authenticated' => false,
            'user_id' => null,
        ]);
});
