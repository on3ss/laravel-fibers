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

it('allows the same path on different domains', function (): void {
    $registry = new PanelRegistry;

    $registry->register(
        Panel::make('admin')
            ->path('dashboard')
            ->domain('admin.example.com'),
    );

    $registry->register(
        Panel::make('provider')
            ->path('dashboard')
            ->domain('provider.example.com'),
    );

    expect($registry->all())->toHaveCount(2);
});

it('rejects the same path on the same domain', function (): void {
    $registry = new PanelRegistry;

    $registry->register(
        Panel::make('admin')
            ->path('dashboard')
            ->domain('example.com'),
    );

    expect(fn () => $registry->register(
        Panel::make('provider')
            ->path('dashboard')
            ->domain('example.com'),
    ))->toThrow(InvalidArgumentException::class);
});

it('rejects overlapping wildcard and literal domain scopes', function (): void {
    $registry = new PanelRegistry;

    $registry->register(
        Panel::make('tenant')
            ->path('dashboard')
            ->domain('{tenant}.example.com'),
    );

    expect(fn () => $registry->register(
        Panel::make('shop')
            ->path('dashboard')
            ->domain('shop.example.com'),
    ))->toThrow(InvalidArgumentException::class);
});

it('rejects a domain-specific path when a host-agnostic path exists', function (): void {
    $registry = new PanelRegistry;

    $registry->register(
        Panel::make('admin')
            ->path('dashboard'),
    );

    expect(fn () => $registry->register(
        Panel::make('provider')
            ->path('dashboard')
            ->domain('provider.example.com'),
    ))->toThrow(InvalidArgumentException::class);
});

it('allows different paths on the same domain', function (): void {
    $registry = new PanelRegistry;

    $registry->register(
        Panel::make('admin')
            ->path('admin')
            ->domain('example.com'),
    );

    $registry->register(
        Panel::make('provider')
            ->path('provider')
            ->domain('example.com'),
    );

    expect($registry->all())->toHaveCount(2);
});

it('treats domain names case-insensitively', function (): void {
    $registry = new PanelRegistry;

    $registry->register(
        Panel::make('admin')
            ->path('dashboard')
            ->domain('EXAMPLE.COM'),
    );

    expect(fn () => $registry->register(
        Panel::make('provider')
            ->path('dashboard')
            ->domain('example.com'),
    ))->toThrow(InvalidArgumentException::class);
});

it('freezes a panel after successful registration', function (): void {
    $registry = new PanelRegistry;
    $panel = Panel::make('admin');

    $registry->register($panel);

    expect($panel->isFrozen())->toBeTrue()
        ->and($registry->get('admin'))->toBe($panel);
});

it('does not freeze a panel when registration fails', function (): void {
    $registry = new PanelRegistry;

    $registry->register(
        Panel::make('admin')->path('dashboard'),
    );

    $panel = Panel::make('provider')->path('dashboard');

    expect(fn () => $registry->register($panel))
        ->toThrow(InvalidArgumentException::class);

    expect($panel->isFrozen())->toBeFalse();

    $panel->path('provider');

    expect($panel->getPath())->toBe('provider');
});
