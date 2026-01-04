<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AssignRecipeToSlot;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for assigning a recipe to a slot.
 */
final readonly class AssignRecipeToSlotController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(AssignRecipeToSlotRequest $request, string $cycleMenu): JsonResponse
    {
        $command = new AssignRecipeToSlotCommand(
            cycleMenuId: $cycleMenu,
            menuDayId: $request->validated('menu_day_id'),
            mealPeriodId: $request->validated('meal_period_id'),
            recipeId: $request->validated('recipe_id'),
            sortOrder: (int) $request->validated('sort_order', 0),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to assign recipe to slot')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'menu-items',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_CREATED);
    }
}
