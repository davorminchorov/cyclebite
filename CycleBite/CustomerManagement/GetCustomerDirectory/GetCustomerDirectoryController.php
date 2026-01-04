<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerDirectory;

use App\Http\Resources\JsonApiCollection;
use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting the customer directory.
 */
final readonly class GetCustomerDirectoryController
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

        $tags = $request->query('tags');
        $tagsArray = null;

        if (is_string($tags)) {
            $tagsArray = array_filter(explode(',', $tags));
        } elseif (is_array($tags)) {
            $tagsArray = $tags;
        }

        $query = new GetCustomerDirectoryQuery(
            tenantId: $tenantId,
            search: $request->query('search'),
            tags: $tagsArray,
            page: (int) $request->query('page', 1),
            perPage: min((int) $request->query('per_page', 20), 100),
        );

        $customers = $this->queryBus->dispatch($query);

        return JsonApiCollection::make($customers, CustomerDirectoryResource::class)
            ->toResponse();
    }
}
