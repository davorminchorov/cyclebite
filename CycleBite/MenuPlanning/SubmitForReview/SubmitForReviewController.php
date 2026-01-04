<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\SubmitForReview;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for submitting a menu for review.
 */
final readonly class SubmitForReviewController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(string $cycleMenu): JsonResponse
    {
        $command = new SubmitForReviewCommand(
            cycleMenuId: $cycleMenu,
            submittedBy: (string) Auth::id(),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to submit menu for review')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'cycle-menus',
                'id' => $result->getValue(),
                'attributes' => [
                    'status' => 'pending_review',
                ],
            ],
        ], Response::HTTP_OK);
    }
}
