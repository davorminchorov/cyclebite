<?php

declare(strict_types=1);

namespace CycleBite\Tenant\RegisterTenant;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Tenant\TenantAggregate;
use CycleBite\Tenant\TenantId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for RegisterTenantCommand.
 */
final readonly class RegisterTenantHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param RegisterTenantCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        $tenantId = TenantId::create();

        $tenant = TenantAggregate::register(
            tenantId: $tenantId,
            name: $command->name,
            timezone: $command->timezone,
            locale: $command->locale,
        );

        $this->repository->persist($tenant);

        return Result::success($tenantId->toString());
    }
}
