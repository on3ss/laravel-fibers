<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use LogicException;

class PanelContext
{
    protected ?Panel $panel = null;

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
}
