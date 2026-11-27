<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelProvider;
use On3ss\Fibers\Panel\PanelUrlGenerator;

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

it('registers routes under the configured panel domain', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')
                ->path('dashboard')
                ->domain('provider.example.test')
                ->middleware(['web']);
        }

        protected function routes(): void
        {
            Route::get('/', fn () => 'Provider dashboard')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    $this->get('http://provider.example.test/dashboard')
        ->assertOk()
        ->assertSeeText('Provider dashboard');

    expect(Route::has('provider.dashboard'))->toBeTrue();
});

it('generates URLs for path-based panels', function (): void {
    $provider = new class(app()) extends PanelProvider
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

    app()->register($provider);

    $url = app(PanelUrlGenerator::class)
        ->route('admin', 'dashboard');

    expect(parse_url($url, PHP_URL_PATH))
        ->toBe('/admin/dashboard');
});

it('generates URLs for domain-based panels', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')
                ->path('dashboard')
                ->domain('provider.example.test');
        }

        protected function routes(): void
        {
            Route::get('/', fn () => 'Provider')
                ->name('dashboard');
        }
    };

    app()->register($provider);

    $url = app(PanelUrlGenerator::class)
        ->route('provider', 'dashboard');

    expect(parse_url($url, PHP_URL_HOST))
        ->toBe('provider.example.test')
        ->and(parse_url($url, PHP_URL_PATH))
        ->toBe('/dashboard');
});
