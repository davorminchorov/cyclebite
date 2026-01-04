<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a category is updated.
 */
final class CategoryUpdated extends DomainEvent
{
    public function __construct(
        public readonly string $categoryId,
        public readonly ?string $name,
        public readonly ?string $description,
        public readonly string $updatedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            categoryId: $payload['category_id'],
            name: $payload['name'] ?? null,
            description: $payload['description'] ?? null,
            updatedAt: $payload['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'description' => $this->description,
            'updated_at' => $this->updatedAt,
        ];
    }
}
