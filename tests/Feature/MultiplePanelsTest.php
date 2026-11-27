<?php

declare(strict_types=1);

use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelManager;
use On3ss\Fibers\Panel\PanelProvider;
use On3ss\Fibers\Panel\PanelRegistry;

it('registers multiple independent panels', function (): void {
    $adminProvider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')
                ->path('admin')
                ->middleware(['web'])
                ->authGuard('web');
        }
    };

    $providerProvider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')
                ->path('provider')
                ->middleware(['web', 'auth'])
                ->authGuard('provider');
        }
    };

    app()->register($adminProvider);
    app()->register($providerProvider);

    $registry = app(PanelRegistry::class);

    expect($registry->all())->toHaveCount(2)
        ->and($registry->has('admin'))->toBeTrue()
        ->and($registry->has('provider'))->toBeTrue()
        ->and($registry->get('admin')->getPath())->toBe('admin')
        ->and($registry->get('provider')->getPath())->toBe('provider')
        ->and($registry->get('admin')->getAuthGuard())->toBe('web')
        ->and($registry->get('provider')->getAuthGuard())->toBe('provider');
});

it('resolves the configured default among multiple panels', function (): void {
    config()->set('fibers.default_panel', 'provider');

    $adminProvider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('admin');
        }
    };

    $providerProvider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')->path('provider');
        }
    };

    app()->register($adminProvider);
    app()->register($providerProvider);

    expect(app(PanelManager::class)->default()->id())
        ->toBe('provider');
});

it('does not register the same provider twice', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('admin');
        }
    };

    app()->register($provider);
    app()->register($provider);

    expect(app(PanelRegistry::class)->all())->toHaveCount(1);
});

it('rejects duplicate panel identifiers from different providers', function (): void {
    $first = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('admin');
        }
    };

    $second = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('backoffice');
        }
    };

    app()->register($first);

    expect(fn () => app()->register($second))
        ->toThrow(InvalidArgumentException::class);
});

it('rejects duplicate paths from different providers', function (): void {
    $first = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('dashboard');
        }
    };

    $second = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('provider')->path('dashboard');
        }
    };

    app()->register($first);

    expect(fn () => app()->register($second))
        ->toThrow(InvalidArgumentException::class);
});
