<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Factory as AuthFactory;
use Illuminate\Contracts\Auth\Guard;
use LogicException;

class PanelContext
{
    protected ?Panel $panel = null;

    public function __construct(
        protected AuthFactory $auth,
    ) {}

    public function set(Panel $panel): void
    {
        $this->panel = $panel;
    }

    public function panel(): Panel
    {
        return $this->panel ?? throw new LogicException(
            'No active Fibers panel has been set.',
        );
    }

    public function hasPanel(): bool
    {
        return $this->panel !== null;
    }

    public function guard(): Guard
    {
        return $this->auth->guard(
            $this->panel()->getAuthGuard(),
        );
    }

    public function user(): ?Authenticatable
    {
        return $this->guard()->user();
    }

    public function check(): bool
    {
        return $this->guard()->check();
    }
}
