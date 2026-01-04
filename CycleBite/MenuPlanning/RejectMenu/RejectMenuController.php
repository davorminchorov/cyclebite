<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\RejectMenu;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for rejecting a menu.
 */
final readonly class RejectMenuController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(RejectMenuRequest $request, string $cycleMenu): JsonResponse
    {
        $command = new RejectMenuCommand(
            cycleMenuId: $cycleMenu,
            rejectedBy: (string) Auth::id(),
            reason: $request->validated('reason'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to reject menu')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'cycle-menus',
                'id' => $result->getValue(),
                'attributes' => [
                    'status' => 'draft',
                ],
            ],
        ], Response::HTTP_OK);
    }
}
