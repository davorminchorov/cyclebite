<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a new customer is created.
 */
final class CustomerCreated extends DomainEvent
{
    /**
     * @param  array<string>  $tags
     */
    public function __construct(
        public readonly string $customerId,
        public readonly string $tenantId,
        public readonly string $name,
        public readonly string $email,
        public readonly ?string $phone,
        public readonly ?string $address,
        public readonly ?string $notes,
        public readonly array $tags,
        public readonly string $createdAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            tenantId: $payload['tenant_id'],
            name: $payload['name'],
            email: $payload['email'],
            phone: $payload['phone'] ?? null,
            address: $payload['address'] ?? null,
            notes: $payload['notes'] ?? null,
            tags: $payload['tags'] ?? [],
            createdAt: $payload['created_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'tenant_id' => $this->tenantId,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'notes' => $this->notes,
            'tags' => $this->tags,
            'created_at' => $this->createdAt,
        ];
    }
}
