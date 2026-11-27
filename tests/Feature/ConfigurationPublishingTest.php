<?php

declare(strict_types=1);

it('publishes the fibers configuration', function (): void {
    $this->artisan('vendor:publish', [
        '--tag' => 'fibers-config',
    ])->assertSuccessful();

    expect(file_exists(config_path('fibers.php')))->toBeTrue();
});
