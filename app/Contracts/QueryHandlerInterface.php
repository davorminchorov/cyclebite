<?php

declare(strict_types=1);

namespace App\Contracts;

/**
 * Interface for query handlers.
 *
 * Each query has exactly one handler that executes it.
 */
interface QueryHandlerInterface
{
    /**
     * Execute the query and return the result.
     */
    public function handle(QueryInterface $query): mixed;
}
