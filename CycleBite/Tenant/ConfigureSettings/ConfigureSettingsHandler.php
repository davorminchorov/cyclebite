<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureSettings;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Tenant\TenantAggregate;
use CycleBite\Tenant\TenantId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for ConfigureSettingsCommand.
 */
final readonly class ConfigureSettingsHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param ConfigureSettingsCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        $tenantId = TenantId::fromString($command->tenantId);

        /** @var TenantAggregate $tenant */
        $tenant = $this->repository->retrieve($tenantId);

        try {
            $tenant->configureSettings(
                timezone: $command->timezone,
                locale: $command->locale,
                settings: $command->settings,
            );

            $this->repository->persist($tenant);

            return Result::success($tenantId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage(), 'TENANT_ARCHIVED');
        }
    }
}
