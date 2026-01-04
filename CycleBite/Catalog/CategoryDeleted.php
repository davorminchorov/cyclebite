<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a category is soft deleted.
 */
final class CategoryDeleted extends DomainEvent
{
    public function __construct(
        public readonly string $categoryId,
        public readonly string $deletedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            categoryId: $payload['category_id'],
            deletedAt: $payload['deleted_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'category_id' => $this->categoryId,
            'deleted_at' => $this->deletedAt,
        ];
    }
}
