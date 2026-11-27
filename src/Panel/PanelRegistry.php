<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use InvalidArgumentException;
use OutOfBoundsException;

class PanelRegistry
{
    /**
     * @var array<string, Panel>
     */
    protected array $panels = [];

    public function register(Panel $panel): void
    {
        $id = $panel->id();
        $path = $panel->getPath();

        if (isset($this->panels[$id])) {
            throw new InvalidArgumentException(
                "A panel with identifier [{$id}] is already registered.",
            );
        }

        foreach ($this->panels as $registeredPanel) {
            if ($registeredPanel->getPath() === $path) {
                throw new InvalidArgumentException(
                    "The panel path [{$path}] is already registered.",
                );
            }
        }

        $this->panels[$id] = $panel;
    }

    public function get(string $id): Panel
    {
        if (! isset($this->panels[$id])) {
            throw new OutOfBoundsException(
                "Panel [{$id}] is not registered.",
            );
        }

        return $this->panels[$id];
    }

    public function has(string $id): bool
    {
        return isset($this->panels[$id]);
    }

    /**
     * @return array<string, Panel>
     */
    public function all(): array
    {
        return $this->panels;
    }
}
