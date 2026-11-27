<?php

declare(strict_types=1);

namespace On3ss\Fibers\Tests;

use On3ss\Fibers\FibersServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            FibersServiceProvider::class,
        ];
    }
}
