<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\Projector;
use Carbon\CarbonImmutable;
use EventSauce\EventSourcing\Message;
use Illuminate\Support\Facades\DB;

/**
 * Projector that builds the Category read model from events.
 */
class CategoryProjector extends Projector
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    public function projectorName(): string
    {
        return 'category_projector';
    }

    /**
     * Reset the projector by truncating the categories table.
     */
    public function reset(): void
    {
        DB::table('categories')->truncate();
    }

    /**
     * Apply CategoryCreated event - create the category record.
     */
    protected function applyCategoryCreated(CategoryCreated $event, Message $message): void
    {
        Category::create([
            'id' => $event->categoryId,
            'tenant_id' => $event->tenantId,
            'name' => $event->name,
            'description' => $event->description,
            'sort_order' => $event->sortOrder,
            'created_at' => CarbonImmutable::parse($event->createdAt),
            'updated_at' => CarbonImmutable::parse($event->createdAt),
        ]);
    }

    /**
     * Apply CategoryUpdated event - update the category record.
     */
    protected function applyCategoryUpdated(CategoryUpdated $event, Message $message): void
    {
        $category = Category::withoutGlobalScopes()->find($event->categoryId);

        if ($category === null) {
            return;
        }

        $updates = [
            'updated_at' => CarbonImmutable::parse($event->updatedAt),
        ];

        if ($event->name !== null) {
            $updates['name'] = $event->name;
        }

        if ($event->description !== null) {
            $updates['description'] = $event->description;
        }

        $category->update($updates);
    }

    /**
     * Apply CategoriesReordered event - update the sort order.
     */
    protected function applyCategoriesReordered(CategoriesReordered $event, Message $message): void
    {
        $category = Category::withoutGlobalScopes()->find($event->categoryId);

        if ($category === null) {
            return;
        }

        $category->update([
            'sort_order' => $event->sortOrder,
            'updated_at' => CarbonImmutable::parse($event->reorderedAt),
        ]);
    }

    /**
     * Apply CategoryDeleted event - soft delete the category.
     */
    protected function applyCategoryDeleted(CategoryDeleted $event, Message $message): void
    {
        $category = Category::withoutGlobalScopes()->find($event->categoryId);

        if ($category === null) {
            return;
        }

        $category->update([
            'deleted_at' => CarbonImmutable::parse($event->deletedAt),
        ]);
    }
}
