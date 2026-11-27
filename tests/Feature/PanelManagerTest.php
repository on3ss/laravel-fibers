<?php

declare(strict_types=1);

use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelManager;
use On3ss\Fibers\Panel\PanelProvider;

it('resolves the configured default panel', function (): void {
    $provider = new class(app()) extends PanelProvider
    {
        public function panel(): Panel
        {
            return Panel::make('admin')->path('admin');
        }
    };

    app()->register($provider);

    expect(app(PanelManager::class)->default()->id())
        ->toBe('admin');
});

it('throws when the configured default panel is not registered', function (): void {
    config()->set('fibers.default_panel', 'missing');

    expect(fn () => app(PanelManager::class)->default())
        ->toThrow(OutOfBoundsException::class);
});

it('throws when no default panel is configured', function (): void {
    config()->set('fibers.default_panel', null);

    expect(fn () => app(PanelManager::class)->default())
        ->toThrow(LogicException::class);
});
