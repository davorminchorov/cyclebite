<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\CreateCycleMenu;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for cycle menu creation.
 */
final readonly class CreateCycleMenuController
{
    public function __construct(
        private CommandBus $commandBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(CreateCycleMenuRequest $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $command = new CreateCycleMenuCommand(
            tenantId: $tenantId,
            name: $request->validated('name'),
            createdBy: (string) Auth::id(),
            description: $request->validated('description'),
            cycleLengthDays: (int) $request->validated('cycle_length_days', 7),
            pauseBehavior: $request->validated('pause_behavior', 'skip'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to create cycle menu')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'cycle-menus',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_CREATED);
    }
}
