<?php

use Illuminate\Support\Facades\Config;
use On3ss\Fibers\FibersServiceProvider;

it('registers the fibers service provider', function () {
    expect(
        app()->providerIsLoaded(FibersServiceProvider::class),
    )->toBeTrue();
});

it('loads the fibers configuration', function () {
    expect(Config::get('fibers.enabled'))->toBeTrue()
        ->and(Config::get('fibers.default_panel'))->toBe('admin')
        ->and(Config::get('fibers.panels'))->toBe([]);
});
