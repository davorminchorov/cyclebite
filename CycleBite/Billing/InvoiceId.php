<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\AggregateId;

/**
 * Invoice aggregate identifier.
 *
 * Uses Snowflake IDs for distributed uniqueness.
 */
final readonly class InvoiceId extends AggregateId
{
}
