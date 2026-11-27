<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel;

use Illuminate\Routing\UrlGenerator;

class PanelUrlGenerator
{
    public function __construct(
        protected PanelRegistry $registry,
        protected UrlGenerator $url,
    ) {}

    /**
     * Generate a URL for a named route belonging to a panel.
     *
     * @param  array<string, mixed>  $parameters
     */
    public function route(
        string $panelId,
        string $name,
        array $parameters = [],
        bool $absolute = true,
    ): string {
        $panel = $this->registry->get($panelId);

        return $this->url->route(
            $panel->id().'.'.$name,
            $parameters,
            $absolute,
        );
    }
}
