<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AddMenuDay;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for adding a menu day.
 */
final readonly class AddMenuDayController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(AddMenuDayRequest $request, string $cycleMenu): JsonResponse
    {
        $command = new AddMenuDayCommand(
            cycleMenuId: $cycleMenu,
            dayNumber: (int) $request->validated('day_number'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to add menu day')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'menu-days',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_CREATED);
    }
}
