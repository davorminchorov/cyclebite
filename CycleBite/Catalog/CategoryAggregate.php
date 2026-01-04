<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * Category aggregate root.
 *
 * Manages category lifecycle through event sourcing.
 * Categories are a flat list (no hierarchy) with sort ordering.
 */
class CategoryAggregate extends AggregateRoot
{
    private string $tenantId = '';
    private string $name = '';
    private ?string $description = null;
    private int $sortOrder = 0;
    private bool $isDeleted = false;

    /**
     * Create a new category.
     */
    public static function create(
        CategoryId $categoryId,
        string $tenantId,
        string $name,
        ?string $description = null,
        int $sortOrder = 0,
    ): self {
        $category = new self($categoryId);

        $category->recordThat(new CategoryCreated(
            categoryId: $categoryId->toString(),
            tenantId: $tenantId,
            name: $name,
            description: $description,
            sortOrder: $sortOrder,
            createdAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $category;
    }

    /**
     * Update the category.
     */
    public function update(
        ?string $name = null,
        ?string $description = null,
    ): void {
        $this->assertNotDeleted();

        if ($name === null && $description === null) {
            return;
        }

        $this->recordThat(new CategoryUpdated(
            categoryId: $this->aggregateRootId()->toString(),
            name: $name,
            description: $description,
            updatedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Reorder the category (change sort order).
     */
    public function reorder(int $sortOrder): void
    {
        $this->assertNotDeleted();

        if ($this->sortOrder === $sortOrder) {
            return;
        }

        $this->recordThat(new CategoriesReordered(
            categoryId: $this->aggregateRootId()->toString(),
            sortOrder: $sortOrder,
            reorderedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Soft delete the category.
     */
    public function delete(): void
    {
        $this->assertNotDeleted();

        $this->recordThat(new CategoryDeleted(
            categoryId: $this->aggregateRootId()->toString(),
            deletedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Get the tenant ID.
     */
    public function getTenantId(): string
    {
        return $this->tenantId;
    }

    /**
     * Get the category name.
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Get the category description.
     */
    public function getDescription(): ?string
    {
        return $this->description;
    }

    /**
     * Get the sort order.
     */
    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    /**
     * Check if the category is deleted.
     */
    public function isDeleted(): bool
    {
        return $this->isDeleted;
    }

    /**
     * Apply CategoryCreated event.
     */
    protected function applyCategoryCreated(CategoryCreated $event): void
    {
        $this->tenantId = $event->tenantId;
        $this->name = $event->name;
        $this->description = $event->description;
        $this->sortOrder = $event->sortOrder;
    }

    /**
     * Apply CategoryUpdated event.
     */
    protected function applyCategoryUpdated(CategoryUpdated $event): void
    {
        if ($event->name !== null) {
            $this->name = $event->name;
        }

        if ($event->description !== null) {
            $this->description = $event->description;
        }
    }

    /**
     * Apply CategoriesReordered event.
     */
    protected function applyCategoriesReordered(CategoriesReordered $event): void
    {
        $this->sortOrder = $event->sortOrder;
    }

    /**
     * Apply CategoryDeleted event.
     */
    protected function applyCategoryDeleted(CategoryDeleted $event): void
    {
        $this->isDeleted = true;
    }

    /**
     * Assert that the category is not deleted.
     *
     * @throws \DomainException
     */
    private function assertNotDeleted(): void
    {
        if ($this->isDeleted) {
            throw new \DomainException('Cannot perform action on deleted category.');
        }
    }
}
