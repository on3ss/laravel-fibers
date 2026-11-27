<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelProvider;

it('registers routes under the configured panel prefix', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->middleware(['web']);
        }

        protected function routes(): void
        {
            Route::get('/dashboard', fn () => 'Admin dashboard')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    $this->get('/admin/dashboard')
        ->assertOk()
        ->assertSeeText('Admin dashboard');

    expect(Route::has('admin.dashboard'))->toBeTrue();
});

it('isolates routes belonging to different panels', function (): void {
    $admin = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('admin');
        }

        protected function routes(): void
        {
            Route::get('/dashboard', fn () => 'Admin')
                ->name('dashboard');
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
            Route::get('/dashboard', fn () => 'Provider')
                ->name('dashboard');
        }
    };

    app()->register($admin);
    app()->register($provider);

    $this->get('/admin/dashboard')
        ->assertOk()
        ->assertSeeText('Admin');

    $this->get('/provider/dashboard')
        ->assertOk()
        ->assertSeeText('Provider');

    expect(Route::has('admin.dashboard'))->toBeTrue()
        ->and(Route::has('provider.dashboard'))->toBeTrue();
});
