<?php

declare(strict_types=1);

namespace CycleBite\Onboarding\GetOnboardingProgress;

use App\Http\Controllers\Controller;
use App\Http\Resources\JsonApiError;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for getting onboarding progress.
 */
final class GetOnboardingProgressController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
    ) {}

    /**
     * Get the current onboarding progress for the authenticated user's tenant.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user === null) {
            return JsonApiError::unauthorized('Authentication required.');
        }

        $query = new GetOnboardingProgressQuery(
            tenantId: $user->tenant_id,
        );

        $result = $this->queryBus->ask($query);

        if (! $result->isSuccess()) {
            return JsonApiError::notFound($result->getError());
        }

        return (new OnboardingProgressResource($result->getValue()))
            ->response()
            ->setStatusCode(200);
    }
}
