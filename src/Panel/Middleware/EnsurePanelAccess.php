<?php

declare(strict_types=1);

namespace On3ss\Fibers\Panel\Middleware;

use Closure;
use Illuminate\Http\Request;
use On3ss\Fibers\Panel\PanelContext;
use Symfony\Component\HttpFoundation\Response;

class EnsurePanelAccess
{
    public function __construct(
        protected PanelContext $context,
    ) {}

    public function handle(
        Request $request,
        Closure $next,
    ): Response {
        $user = $this->context->user();

        abort_unless(
            $user !== null && $this->context->panel()->canAccess($user),
            403,
        );

        return $next($request);
    }
}
