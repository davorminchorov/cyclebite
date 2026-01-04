<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a new category is created.
 */
final class CategoryCreated extends DomainEvent
{
    public function __construct(
        public readonly string $categoryId,
        public readonly string $tenantId,
        public readonly string $name,
        public readonly ?string $description,
        public readonly int $sortOrder,
        public readonly string $createdAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            categoryId: $payload['category_id'],
            tenantId: $payload['tenant_id'],
            name: $payload['name'],
            description: $payload['description'] ?? null,
            sortOrder: $payload['sort_order'],
            createdAt: $payload['created_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'category_id' => $this->categoryId,
            'tenant_id' => $this->tenantId,
            'name' => $this->name,
            'description' => $this->description,
            'sort_order' => $this->sortOrder,
            'created_at' => $this->createdAt,
        ];
    }
}
