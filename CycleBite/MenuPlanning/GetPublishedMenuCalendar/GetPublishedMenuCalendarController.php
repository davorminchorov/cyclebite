<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetPublishedMenuCalendar;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting the published menu calendar.
 */
final readonly class GetPublishedMenuCalendarController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetPublishedMenuCalendarQuery(
            tenantId: $tenantId,
            startDate: $request->query('filter.start_date'),
            endDate: $request->query('filter.end_date'),
        );

        $result = $this->queryBus->dispatch($query);

        if ($result['menu'] === null) {
            return response()->json([
                'data' => null,
                'meta' => [
                    'calendar' => [],
                    'message' => 'No published menu found',
                ],
            ], Response::HTTP_OK);
        }

        return response()->json([
            'data' => [
                'type' => 'cycle-menus',
                'id' => $result['menu']->id,
                'attributes' => [
                    'name' => $result['menu']->name,
                    'cycle_length_days' => $result['menu']->cycle_length_days,
                    'start_date' => $result['menu']->start_date?->toDateString(),
                ],
            ],
            'meta' => [
                'calendar' => $result['calendar'],
            ],
        ], Response::HTTP_OK);
    }
}
