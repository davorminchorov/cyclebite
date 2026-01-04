<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a customer is updated.
 */
final class CustomerUpdated extends DomainEvent
{
    public function __construct(
        public readonly string $customerId,
        public readonly ?string $name,
        public readonly ?string $email,
        public readonly ?string $phone,
        public readonly ?string $address,
        public readonly ?string $notes,
        public readonly string $updatedAt,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            customerId: $payload['customer_id'],
            name: $payload['name'] ?? null,
            email: $payload['email'] ?? null,
            phone: $payload['phone'] ?? null,
            address: $payload['address'] ?? null,
            notes: $payload['notes'] ?? null,
            updatedAt: $payload['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'customer_id' => $this->customerId,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'notes' => $this->notes,
            'updated_at' => $this->updatedAt,
        ];
    }
}
