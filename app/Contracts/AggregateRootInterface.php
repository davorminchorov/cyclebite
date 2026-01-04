<?php

declare(strict_types=1);

namespace App\Contracts;

use EventSauce\EventSourcing\AggregateRootId;

/**
 * Interface for aggregate roots.
 *
 * Aggregate roots are the consistency boundary for domain operations.
 * They protect invariants and emit domain events.
 */
interface AggregateRootInterface
{
    /**
     * Get the aggregate root identifier.
     */
    public function aggregateRootId(): AggregateRootId;

    /**
     * Get the aggregate root identifier as a string.
     */
    public function aggregateRootIdAsString(): string;

    /**
     * Get the tenant ID for this aggregate, if tenant-scoped.
     */
    public function tenantId(): ?string;
}
