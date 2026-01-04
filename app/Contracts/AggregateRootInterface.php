<?php

declare(strict_types=1);

namespace App\Contracts;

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
    public function aggregateRootId(): string;
}
