<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\SelectCycleMenu;

use App\Http\Controllers\Controller;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;

/**
 * Controller for selecting a cycle menu subscription.
 */
class SelectCycleMenuController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    public function __invoke(SelectCycleMenuRequest $request, string $customerId): JsonResponse
    {
        $command = new SelectCycleMenuCommand(
            customerId: $customerId,
            cycleMenuId: $request->validated('cycle_menu_id'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '422',
                        'title' => 'Validation Error',
                        'detail' => $result->getError(),
                    ],
                ],
            ], 422);
        }

        return response()->json([
            'data' => [
                'type' => 'customers',
                'id' => $result->getValue(),
            ],
        ]);
    }
}
