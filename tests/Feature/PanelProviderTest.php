<?php

declare(strict_types=1);

use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelProvider;
use On3ss\Fibers\Panel\PanelRegistry;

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
