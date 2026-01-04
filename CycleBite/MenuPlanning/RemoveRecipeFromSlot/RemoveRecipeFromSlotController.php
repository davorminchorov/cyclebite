<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\RemoveRecipeFromSlot;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for removing a recipe from a slot.
 */
final readonly class RemoveRecipeFromSlotController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(string $cycleMenu, string $menuItem): JsonResponse
    {
        $command = new RemoveRecipeFromSlotCommand(
            cycleMenuId: $cycleMenu,
            menuItemId: $menuItem,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to remove recipe from slot')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
