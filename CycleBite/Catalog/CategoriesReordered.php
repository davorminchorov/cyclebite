<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when categories are reordered.
 *
 * Note: This event is applied per-category in the aggregate.
 */
final class CategoriesReordered extends DomainEvent
{
    public function __construct(
        public readonly string $categoryId,
        public readonly int $sortOrder,
        public readonly string $reorderedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            categoryId: $payload['category_id'],
            sortOrder: $payload['sort_order'],
            reorderedAt: $payload['reordered_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'category_id' => $this->categoryId,
            'sort_order' => $this->sortOrder,
            'reordered_at' => $this->reorderedAt,
        ];
    }
}
