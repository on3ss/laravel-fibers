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

        if (isset($this->panels[$id])) {
            throw new InvalidArgumentException(
                "A panel with identifier [{$id}] is already registered.",
            );
        }

        foreach ($this->panels as $registeredPanel) {
            if (
                $registeredPanel->getPath() === $panel->getPath()
                && $this->domainsConflict(
                    $registeredPanel->getDomain(),
                    $panel->getDomain(),
                )
            ) {
                throw new InvalidArgumentException(
                    "The panel route scope for path [{$panel->getPath()}] conflicts with an already registered panel.",
                );
            }
        }

        $panel->freeze();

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

    protected function domainsConflict(
        ?string $first,
        ?string $second,
    ): bool {
        // A domain-agnostic route can match every host.
        if ($first === null || $second === null) {
            return true;
        }

        $first = $this->normalizeDomain($first);
        $second = $this->normalizeDomain($second);

        $firstLabels = explode('.', $first);
        $secondLabels = explode('.', $second);

        if (count($firstLabels) !== count($secondLabels)) {
            return false;
        }

        foreach ($firstLabels as $index => $firstLabel) {
            $secondLabel = $secondLabels[$index];

            $firstIsDynamic = str_contains($firstLabel, '{');
            $secondIsDynamic = str_contains($secondLabel, '{');

            if (
                ! $firstIsDynamic
                && ! $secondIsDynamic
                && $firstLabel !== $secondLabel
            ) {
                return false;
            }
        }

        return true;
    }

    protected function normalizeDomain(string $domain): string
    {
        return strtolower(rtrim(trim($domain), '.'));
    }
}
