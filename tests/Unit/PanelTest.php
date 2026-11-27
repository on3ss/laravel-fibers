<?php

declare(strict_types=1);

use On3ss\Fibers\Panel\Panel;

it('creates a panel with its identifier as the default path', function (): void {
    $panel = Panel::make('admin');

    expect($panel->id())->toBe('admin')
        ->and($panel->getPath())->toBe('admin');
});

it('allows configuring a panel path', function (): void {
    $panel = Panel::make('admin')->path('/backoffice/');

    expect($panel->getPath())->toBe('backoffice');
});

it('allows configuring middleware', function (): void {
    $panel = Panel::make('admin')->middleware([
        'web',
        'auth',
    ]);

    expect($panel->getMiddleware())->toBe([
        'web',
        'auth',
    ]);
});

it('allows configuring an authentication guard', function (): void {
    $panel = Panel::make('admin')->authGuard('web');

    expect($panel->getAuthGuard())->toBe('web');
});

it('supports fluent configuration', function (): void {
    $panel = Panel::make('admin')
        ->path('backoffice')
        ->middleware(['web', 'auth'])
        ->authGuard('web');

    expect($panel->id())->toBe('admin')
        ->and($panel->getPath())->toBe('backoffice')
        ->and($panel->getMiddleware())->toBe(['web', 'auth'])
        ->and($panel->getAuthGuard())->toBe('web');
});

it('rejects invalid panel identifiers', function (): void {
    Panel::make('Invalid Panel');
})->throws(InvalidArgumentException::class);

it('allows configuring a panel domain', function (): void {
    $panel = Panel::make('provider')
        ->domain('provider.example.com');

    expect($panel->getDomain())
        ->toBe('provider.example.com');
});

it('allows a panel without a domain', function (): void {
    $panel = Panel::make('admin');

    expect($panel->getDomain())->toBeNull();
});
