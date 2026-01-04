<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\PauseMenu;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for pausing a menu.
 */
final readonly class PauseMenuController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(PauseMenuRequest $request, string $cycleMenu): JsonResponse
    {
        $command = new PauseMenuCommand(
            cycleMenuId: $cycleMenu,
            pausedBy: (string) Auth::id(),
            reason: $request->validated('reason'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to pause menu')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'cycle-menus',
                'id' => $result->getValue(),
                'attributes' => [
                    'status' => 'paused',
                ],
            ],
        ], Response::HTTP_OK);
    }
}
