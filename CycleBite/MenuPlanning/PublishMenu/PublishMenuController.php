<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\PublishMenu;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for publishing a menu.
 */
final readonly class PublishMenuController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(PublishMenuRequest $request, string $cycleMenu): JsonResponse
    {
        $command = new PublishMenuCommand(
            cycleMenuId: $cycleMenu,
            publishedBy: (string) Auth::id(),
            startDate: $request->validated('start_date'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to publish menu')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'cycle-menus',
                'id' => $result->getValue(),
                'attributes' => [
                    'status' => 'published',
                ],
            ],
        ], Response::HTTP_OK);
    }
}
