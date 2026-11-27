<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel\Middleware;

use Closure;
use Illuminate\Http\Request;
use On3ss\Fibers\Panel\PanelContext;
use On3ss\Fibers\Panel\PanelRegistry;
use Symfony\Component\HttpFoundation\Response;

class SetPanelContext
{
    public function __construct(
        protected PanelRegistry $registry,
        protected PanelContext $context,
    ) {}

    public function handle(
        Request $request,
        Closure $next,
        string $panelId,
    ): Response {
        $this->context->set(
            $this->registry->get($panelId),
        );

        return $next($request);
    }
}
