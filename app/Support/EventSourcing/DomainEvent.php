<?php

declare(strict_types=1);

namespace App\Support\EventSourcing;

use EventSauce\EventSourcing\Serialization\SerializablePayload;

/**
 * Base class for domain events.
 *
 * All domain events should extend this class and implement SerializablePayload.
 */
abstract class DomainEvent implements SerializablePayload
{
    /**
     * Create from array payload (for deserialization).
     *
     * @param array<string, mixed> $payload
     */
    abstract public static function fromPayload(array $payload): static;

    /**
     * Convert to array payload (for serialization).
     *
     * @return array<string, mixed>
     */
    abstract public function toPayload(): array;
}
