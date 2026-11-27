<?php

declare(strict_types=1);

use On3ss\Fibers\Panel\Panel;
use On3ss\Fibers\Panel\PanelRegistry;

it('registers a panel', function (): void {
    $registry = new PanelRegistry;
    $panel = Panel::make('admin');

    $registry->register($panel);

    expect($registry->has('admin'))->toBeTrue()
        ->and($registry->get('admin'))->toBe($panel);
});

it('registers multiple panels', function (): void {
    $registry = new PanelRegistry;

    $admin = Panel::make('admin')->path('admin');
    $provider = Panel::make('provider')->path('provider');

    $registry->register($admin);
    $registry->register($provider);

    expect($registry->all())->toHaveCount(2)
        ->and($registry->get('admin'))->toBe($admin)
        ->and($registry->get('provider'))->toBe($provider);
});

it('rejects duplicate panel identifiers', function (): void {
    $registry = new PanelRegistry;

    $registry->register(Panel::make('admin')->path('admin'));

    $registry->register(Panel::make('admin')->path('backoffice'));
})->throws(InvalidArgumentException::class);

it('rejects duplicate panel paths', function (): void {
    $registry = new PanelRegistry;

    $registry->register(Panel::make('admin')->path('dashboard'));

    $registry->register(Panel::make('provider')->path('dashboard'));
})->throws(InvalidArgumentException::class);

it('throws when retrieving an unregistered panel', function (): void {
    $registry = new PanelRegistry;

    $registry->get('unknown');
})->throws(OutOfBoundsException::class);

it('returns false for an unregistered panel', function (): void {
    $registry = new PanelRegistry;

    expect($registry->has('unknown'))->toBeFalse();
});

it('returns an empty array when no panels are registered', function (): void {
    $registry = new PanelRegistry;

    expect($registry->all())->toBe([]);
});
