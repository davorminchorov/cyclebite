<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\UpdateCycleMenu;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for cycle menu update.
 */
final readonly class UpdateCycleMenuController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(UpdateCycleMenuRequest $request, string $cycleMenu): JsonResponse
    {
        $command = new UpdateCycleMenuCommand(
            cycleMenuId: $cycleMenu,
            name: $request->validated('name'),
            description: $request->validated('description'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to update cycle menu')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'cycle-menus',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_OK);
    }
}
