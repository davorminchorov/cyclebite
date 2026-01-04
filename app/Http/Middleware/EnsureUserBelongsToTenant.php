<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Scopes\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;

/**
 * Middleware to ensure the authenticated user belongs to the current tenant context.
 */
class EnsureUserBelongsToTenant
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
        $user = $request->user();
        $currentTenantId = $this->tenantContext->getCurrentTenantId();

        if ($user && $currentTenantId && $user->tenant_id !== $currentTenantId) {
            throw new AccessDeniedHttpException(
                'You do not have access to this tenant.'
            );
        }

        return $next($request);
    }
}
