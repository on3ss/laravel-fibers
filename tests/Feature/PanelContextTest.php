<?php

declare(strict_types=1);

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
