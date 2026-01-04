<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\Projector;
use Carbon\CarbonImmutable;
use EventSauce\EventSourcing\Message;
use Illuminate\Support\Facades\DB;

/**
 * Projector that builds the Recipe, ModifierGroup, and Modifier read models from events.
 */
class RecipeProjector extends Projector
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    public function projectorName(): string
    {
        return 'recipe_projector';
    }

    /**
     * Reset the projector by truncating the related tables.
     */
    public function reset(): void
    {
        DB::table('modifiers')->truncate();
        DB::table('modifier_groups')->truncate();
        DB::table('recipes')->truncate();
    }

    /**
     * Apply RecipeCreated event - create the recipe record.
     */
    protected function applyRecipeCreated(RecipeCreated $event, Message $message): void
    {
        Recipe::create([
            'id' => $event->recipeId,
            'tenant_id' => $event->tenantId,
            'category_id' => $event->categoryId,
            'name' => $event->name,
            'description' => $event->description,
            'base_price_cents' => $event->basePriceCents,
            'currency' => $event->currency,
            'allergens' => $event->allergens,
            'dietary_patterns' => $event->dietaryPatterns,
            'nutritional_data' => null,
            'original_image_path' => null,
            'image_paths' => null,
            'created_at' => CarbonImmutable::parse($event->createdAt),
            'updated_at' => CarbonImmutable::parse($event->createdAt),
        ]);
    }

    /**
     * Apply RecipeUpdated event - update the recipe record.
     */
    protected function applyRecipeUpdated(RecipeUpdated $event, Message $message): void
    {
        $recipe = Recipe::withoutGlobalScopes()->find($event->recipeId);

        if ($recipe === null) {
            return;
        }

        $updates = [
            'updated_at' => CarbonImmutable::parse($event->updatedAt),
        ];

        if ($event->categoryId !== null) {
            $updates['category_id'] = $event->categoryId;
        }

        if ($event->name !== null) {
            $updates['name'] = $event->name;
        }

        if ($event->description !== null) {
            $updates['description'] = $event->description;
        }

        if ($event->basePriceCents !== null) {
            $updates['base_price_cents'] = $event->basePriceCents;
        }

        if ($event->currency !== null) {
            $updates['currency'] = $event->currency;
        }

        $recipe->update($updates);
    }

    /**
     * Apply RecipeImageUploaded event - update image paths.
     */
    protected function applyRecipeImageUploaded(RecipeImageUploaded $event, Message $message): void
    {
        $recipe = Recipe::withoutGlobalScopes()->find($event->recipeId);

        if ($recipe === null) {
            return;
        }

        $recipe->update([
            'original_image_path' => $event->originalPath,
            'image_paths' => $event->imagePaths,
            'updated_at' => CarbonImmutable::parse($event->uploadedAt),
        ]);
    }

    /**
     * Apply NutritionalDataSet event - update nutritional data.
     */
    protected function applyNutritionalDataSet(NutritionalDataSet $event, Message $message): void
    {
        $recipe = Recipe::withoutGlobalScopes()->find($event->recipeId);

        if ($recipe === null) {
            return;
        }

        $recipe->update([
            'nutritional_data' => array_filter([
                'calories' => $event->calories,
                'protein_grams' => $event->proteinGrams,
                'carbs_grams' => $event->carbsGrams,
                'fat_grams' => $event->fatGrams,
                'fiber_grams' => $event->fiberGrams,
                'sodium_mg' => $event->sodiumMg,
            ], fn ($v) => $v !== null),
            'updated_at' => CarbonImmutable::parse($event->setAt),
        ]);
    }

    /**
     * Apply AllergensTagged event - update allergens.
     */
    protected function applyAllergensTagged(AllergensTagged $event, Message $message): void
    {
        $recipe = Recipe::withoutGlobalScopes()->find($event->recipeId);

        if ($recipe === null) {
            return;
        }

        $recipe->update([
            'allergens' => $event->allergens,
            'updated_at' => CarbonImmutable::parse($event->taggedAt),
        ]);
    }

    /**
     * Apply DietaryPatternsTagged event - update dietary patterns.
     */
    protected function applyDietaryPatternsTagged(DietaryPatternsTagged $event, Message $message): void
    {
        $recipe = Recipe::withoutGlobalScopes()->find($event->recipeId);

        if ($recipe === null) {
            return;
        }

        $recipe->update([
            'dietary_patterns' => $event->dietaryPatterns,
            'updated_at' => CarbonImmutable::parse($event->taggedAt),
        ]);
    }

    /**
     * Apply RecipeDeleted event - soft delete the recipe.
     */
    protected function applyRecipeDeleted(RecipeDeleted $event, Message $message): void
    {
        $recipe = Recipe::withoutGlobalScopes()->find($event->recipeId);

        if ($recipe === null) {
            return;
        }

        $recipe->update([
            'deleted_at' => CarbonImmutable::parse($event->deletedAt),
        ]);

        // Remove from search index
        $recipe->unsearchable();
    }

    /**
     * Apply ModifierGroupCreated event - create modifier group.
     */
    protected function applyModifierGroupCreated(ModifierGroupCreated $event, Message $message): void
    {
        ModifierGroup::create([
            'id' => $event->modifierGroupId,
            'recipe_id' => $event->recipeId,
            'name' => $event->name,
            'is_required' => $event->isRequired,
            'sort_order' => $event->sortOrder,
            'created_at' => CarbonImmutable::parse($event->createdAt),
            'updated_at' => CarbonImmutable::parse($event->createdAt),
        ]);
    }

    /**
     * Apply ModifierAdded event - add modifier to group.
     */
    protected function applyModifierAdded(ModifierAdded $event, Message $message): void
    {
        Modifier::create([
            'id' => $event->modifierId,
            'modifier_group_id' => $event->modifierGroupId,
            'name' => $event->name,
            'price_adjustment_cents' => $event->priceAdjustmentCents,
            'sort_order' => $event->sortOrder,
            'created_at' => CarbonImmutable::parse($event->addedAt),
            'updated_at' => CarbonImmutable::parse($event->addedAt),
        ]);
    }

    /**
     * Apply ModifierUpdated event - update modifier.
     */
    protected function applyModifierUpdated(ModifierUpdated $event, Message $message): void
    {
        $modifier = Modifier::find($event->modifierId);

        if ($modifier === null) {
            return;
        }

        $updates = [
            'updated_at' => CarbonImmutable::parse($event->updatedAt),
        ];

        if ($event->name !== null) {
            $updates['name'] = $event->name;
        }

        if ($event->priceAdjustmentCents !== null) {
            $updates['price_adjustment_cents'] = $event->priceAdjustmentCents;
        }

        $modifier->update($updates);
    }

    /**
     * Apply ModifiersReordered event - update modifier sort orders.
     */
    protected function applyModifiersReordered(ModifiersReordered $event, Message $message): void
    {
        foreach ($event->modifierOrder as $modifierId => $sortOrder) {
            Modifier::where('id', $modifierId)->update([
                'sort_order' => $sortOrder,
                'updated_at' => CarbonImmutable::parse($event->reorderedAt),
            ]);
        }
    }

    /**
     * Apply ModifierRemoved event - delete modifier.
     */
    protected function applyModifierRemoved(ModifierRemoved $event, Message $message): void
    {
        Modifier::where('id', $event->modifierId)->delete();
    }

    /**
     * Apply ModifierGroupDeleted event - delete modifier group and its modifiers.
     */
    protected function applyModifierGroupDeleted(ModifierGroupDeleted $event, Message $message): void
    {
        // Modifiers are deleted via cascade, but let's be explicit
        Modifier::where('modifier_group_id', $event->modifierGroupId)->delete();
        ModifierGroup::where('id', $event->modifierGroupId)->delete();
    }
}
