<?php

declare(strict_types=1);

use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Route;
use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelContext;
use On3ss\Fibers\Panel\PanelProvider;

it('makes the active panel available during a request', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('admin');
        }

        protected function routes(): void
        {
            Route::get('/context', function (PanelContext $context) {
                return $context->panel()->id();
            })->name('context');
        }
    };

    app()->register($provider);

    $this->get('/admin/context')
        ->assertOk()
        ->assertSeeText('admin');
});

it('maintains independent panel context across requests', function (): void {
    $admin = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('admin');
        }

        protected function routes(): void
        {
            Route::get(
                '/context',
                fn (PanelContext $context) => $context->panel()->id(),
            )->name('context');
        }
    };

    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')->path('provider');
        }

        protected function routes(): void
        {
            Route::get(
                '/context',
                fn (PanelContext $context) => $context->panel()->id(),
            )->name('context');
        }
    };

    app()->register($admin);
    app()->register($provider);

    $this->get('/admin/context')->assertSeeText('admin');
    $this->get('/provider/context')->assertSeeText('provider');
});

it('uses the configured default guard when no panel guard is specified', function (): void {
    config()->set('auth.defaults.guard', 'web');

    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->middleware(['web']);
        }

        protected function authenticatedRoutes(): void
        {
            Route::get('/context', function (PanelContext $context) {
                return response()->json([
                    'authenticated' => $context->check(),
                    'user_id' => $context->user()?->getAuthIdentifier(),
                ]);
            })->name('context');
        }
    };

    app()->register($provider);

    $this->actingAs(new GenericUser(['id' => 123]), 'web');

    $this->getJson('/admin/context')
        ->assertOk()
        ->assertJson([
            'authenticated' => true,
            'user_id' => 123,
        ]);
});
