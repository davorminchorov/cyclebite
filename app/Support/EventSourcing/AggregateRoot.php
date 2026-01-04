<?php

declare(strict_types=1);

namespace App\Support\EventSourcing;

use App\Contracts\AggregateRootInterface;
use EventSauce\EventSourcing\AggregateRoot as EventSauceAggregateRoot;
use EventSauce\EventSourcing\AggregateRootBehaviour;

/**
 * Base aggregate root class for CycleBite domain aggregates.
 *
 * Extends EventSauce's aggregate root with CycleBite-specific functionality.
 */
abstract class AggregateRoot implements EventSauceAggregateRoot, AggregateRootInterface
{
    use AggregateRootBehaviour;

    /**
     * Get the aggregate root ID as a string.
     */
    public function aggregateRootId(): string
    {
        return $this->aggregateRootId->toString();
    }

    /**
     * Get the tenant ID for this aggregate.
     *
     * Override in aggregates that are tenant-scoped.
     */
    public function tenantId(): ?string
    {
        return null;
    }
}
