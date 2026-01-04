<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureMealPeriods;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Tenant\TenantAggregate;
use CycleBite\Tenant\TenantId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for ConfigureMealPeriodsCommand.
 */
final readonly class ConfigureMealPeriodsHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param ConfigureMealPeriodsCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        $tenantId = TenantId::fromString($command->tenantId);

        /** @var TenantAggregate $tenant */
        $tenant = $this->repository->retrieve($tenantId);

        try {
            $tenant->configureMealPeriods($command->mealPeriods);

            $this->repository->persist($tenant);

            return Result::success($tenantId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage(), 'TENANT_ARCHIVED');
        }
    }
}
