<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a tag is added to a customer.
 */
final class CustomerTagged extends DomainEvent
{
    public function __construct(
        public readonly string $customerId,
        public readonly string $tag,
        public readonly string $taggedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            tag: $payload['tag'],
            taggedAt: $payload['tagged_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'tag' => $this->tag,
            'tagged_at' => $this->taggedAt,
        ];
    }
}
