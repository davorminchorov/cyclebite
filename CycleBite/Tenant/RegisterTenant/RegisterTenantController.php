<?php

declare(strict_types=1);

namespace CycleBite\Tenant\RegisterTenant;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for tenant registration.
 */
final readonly class RegisterTenantController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(RegisterTenantRequest $request): JsonResponse
    {
        $command = new RegisterTenantCommand(
            name: $request->validated('name'),
            timezone: $request->validated('timezone', 'UTC'),
            locale: $request->validated('locale', 'en'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to register tenant')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'tenants',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_CREATED);
    }
}
