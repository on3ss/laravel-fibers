<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use Illuminate\Contracts\Config\Repository;
use LogicException;

class PanelManager
{
    public function __construct(
        protected PanelRegistry $registry,
        protected Repository $config,
    ) {}

    public function default(): Panel
    {
        $id = $this->config->get('fibers.default_panel');

        if (! is_string($id) || $id === '') {
            throw new LogicException(
                'No default Fibers panel has been configured.',
            );
        }

        return $this->registry->get($id);
    }
}
