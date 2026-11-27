<?php

declare(strict_types=1);

use On3ss\Fibers\Panel\PanelRegistry;

it('registers the panel registry as a singleton', function (): void {
    $first = app(PanelRegistry::class);
    $second = app(PanelRegistry::class);

    expect($first)->toBeInstanceOf(PanelRegistry::class)
        ->and($second)->toBe($first);
});
