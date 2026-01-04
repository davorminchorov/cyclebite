<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Scopes\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware to set the current tenant context from the authenticated user.
 */
class TenantScope
{
    public function __construct(
        private TenantContext $tenantContext,
    ) {
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            $this->tenantContext->setCurrentTenantId($user->tenant_id);
        }

        return $next($request);
    }
}
