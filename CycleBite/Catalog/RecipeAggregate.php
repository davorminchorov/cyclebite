<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * Recipe aggregate root.
 *
 * Manages recipe lifecycle, nutritional data, allergens, dietary patterns,
 * and modifier groups through event sourcing.
 */
class RecipeAggregate extends AggregateRoot
{
    private string $tenantId = '';
    private string $categoryId = '';
    private string $name = '';
    private ?string $description = null;
    private int $basePriceCents = 0;
    private string $currency = 'USD';

    /** @var array<string> */
    private array $allergens = [];

    /** @var array<string> */
    private array $dietaryPatterns = [];

    /** @var array{calories?: int, protein_grams?: float, carbs_grams?: float, fat_grams?: float, fiber_grams?: float, sodium_mg?: int} */
    private array $nutritionalData = [];

    /** @var array<string, string> */
    private array $imagePaths = [];

    private ?string $originalImagePath = null;

    /** @var array<string, array{name: string, is_required: bool, sort_order: int, modifiers: array<string, array{name: string, price_adjustment_cents: int, sort_order: int}>}> */
    private array $modifierGroups = [];

    private bool $isDeleted = false;

    /**
     * Create a new recipe.
     *
     * @param array<string> $allergens
     * @param array<string> $dietaryPatterns
     */
    public static function create(
        RecipeId $recipeId,
        string $tenantId,
        string $categoryId,
        string $name,
        ?string $description = null,
        int $basePriceCents = 0,
        string $currency = 'USD',
        array $allergens = [],
        array $dietaryPatterns = [],
    ): self {
        $recipe = new self($recipeId);

        $recipe->recordThat(new RecipeCreated(
            recipeId: $recipeId->toString(),
            tenantId: $tenantId,
            categoryId: $categoryId,
            name: $name,
            description: $description,
            basePriceCents: $basePriceCents,
            currency: $currency,
            allergens: $allergens,
            dietaryPatterns: $dietaryPatterns,
            createdAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $recipe;
    }

    /**
     * Update the recipe.
     */
    public function update(
        ?string $categoryId = null,
        ?string $name = null,
        ?string $description = null,
        ?int $basePriceCents = null,
        ?string $currency = null,
    ): void {
        $this->assertNotDeleted();

        if ($categoryId === null && $name === null && $description === null
            && $basePriceCents === null && $currency === null) {
            return;
        }

        $this->recordThat(new RecipeUpdated(
            recipeId: $this->aggregateRootId()->toString(),
            categoryId: $categoryId,
            name: $name,
            description: $description,
            basePriceCents: $basePriceCents,
            currency: $currency,
            updatedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Upload a recipe image.
     *
     * @param array<string, string> $imagePaths Keyed by size
     */
    public function uploadImage(string $originalPath, array $imagePaths): void
    {
        $this->assertNotDeleted();

        $this->recordThat(new RecipeImageUploaded(
            recipeId: $this->aggregateRootId()->toString(),
            originalPath: $originalPath,
            imagePaths: $imagePaths,
            uploadedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Set nutritional data.
     */
    public function setNutritionalData(
        ?int $calories = null,
        ?float $proteinGrams = null,
        ?float $carbsGrams = null,
        ?float $fatGrams = null,
        ?float $fiberGrams = null,
        ?int $sodiumMg = null,
    ): void {
        $this->assertNotDeleted();

        $this->recordThat(new NutritionalDataSet(
            recipeId: $this->aggregateRootId()->toString(),
            calories: $calories,
            proteinGrams: $proteinGrams,
            carbsGrams: $carbsGrams,
            fatGrams: $fatGrams,
            fiberGrams: $fiberGrams,
            sodiumMg: $sodiumMg,
            setAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Tag allergens.
     *
     * @param array<string> $allergens
     */
    public function tagAllergens(array $allergens): void
    {
        $this->assertNotDeleted();

        $this->recordThat(new AllergensTagged(
            recipeId: $this->aggregateRootId()->toString(),
            allergens: $allergens,
            taggedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Tag dietary patterns.
     *
     * @param array<string> $dietaryPatterns
     */
    public function tagDietaryPatterns(array $dietaryPatterns): void
    {
        $this->assertNotDeleted();

        $this->recordThat(new DietaryPatternsTagged(
            recipeId: $this->aggregateRootId()->toString(),
            dietaryPatterns: $dietaryPatterns,
            taggedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Create a modifier group.
     */
    public function createModifierGroup(
        ModifierGroupId $modifierGroupId,
        string $name,
        bool $isRequired = true,
        int $sortOrder = 0,
    ): void {
        $this->assertNotDeleted();

        $this->recordThat(new ModifierGroupCreated(
            recipeId: $this->aggregateRootId()->toString(),
            modifierGroupId: $modifierGroupId->toString(),
            name: $name,
            isRequired: $isRequired,
            sortOrder: $sortOrder,
            createdAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Add a modifier to a group.
     */
    public function addModifier(
        string $modifierGroupId,
        ModifierId $modifierId,
        string $name,
        int $priceAdjustmentCents = 0,
        int $sortOrder = 0,
    ): void {
        $this->assertNotDeleted();
        $this->assertModifierGroupExists($modifierGroupId);

        $this->recordThat(new ModifierAdded(
            recipeId: $this->aggregateRootId()->toString(),
            modifierGroupId: $modifierGroupId,
            modifierId: $modifierId->toString(),
            name: $name,
            priceAdjustmentCents: $priceAdjustmentCents,
            sortOrder: $sortOrder,
            addedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Update a modifier.
     */
    public function updateModifier(
        string $modifierId,
        ?string $name = null,
        ?int $priceAdjustmentCents = null,
    ): void {
        $this->assertNotDeleted();
        $this->assertModifierExists($modifierId);

        if ($name === null && $priceAdjustmentCents === null) {
            return;
        }

        $this->recordThat(new ModifierUpdated(
            recipeId: $this->aggregateRootId()->toString(),
            modifierId: $modifierId,
            name: $name,
            priceAdjustmentCents: $priceAdjustmentCents,
            updatedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Reorder modifiers within a group.
     *
     * @param array<string, int> $modifierOrder Map of modifier_id => sort_order
     */
    public function reorderModifiers(string $modifierGroupId, array $modifierOrder): void
    {
        $this->assertNotDeleted();
        $this->assertModifierGroupExists($modifierGroupId);

        $this->recordThat(new ModifiersReordered(
            recipeId: $this->aggregateRootId()->toString(),
            modifierGroupId: $modifierGroupId,
            modifierOrder: $modifierOrder,
            reorderedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Remove a modifier from a group.
     */
    public function removeModifier(string $modifierGroupId, string $modifierId): void
    {
        $this->assertNotDeleted();
        $this->assertModifierGroupExists($modifierGroupId);
        $this->assertModifierInGroup($modifierGroupId, $modifierId);

        $this->recordThat(new ModifierRemoved(
            recipeId: $this->aggregateRootId()->toString(),
            modifierGroupId: $modifierGroupId,
            modifierId: $modifierId,
            removedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Delete a modifier group.
     */
    public function deleteModifierGroup(string $modifierGroupId): void
    {
        $this->assertNotDeleted();
        $this->assertModifierGroupExists($modifierGroupId);

        $this->recordThat(new ModifierGroupDeleted(
            recipeId: $this->aggregateRootId()->toString(),
            modifierGroupId: $modifierGroupId,
            deletedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Soft delete the recipe.
     */
    public function delete(): void
    {
        $this->assertNotDeleted();

        $this->recordThat(new RecipeDeleted(
            recipeId: $this->aggregateRootId()->toString(),
            deletedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    // Getters

    public function getTenantId(): string
    {
        return $this->tenantId;
    }

    public function getCategoryId(): string
    {
        return $this->categoryId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getBasePriceCents(): int
    {
        return $this->basePriceCents;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    /**
     * @return array<string>
     */
    public function getAllergens(): array
    {
        return $this->allergens;
    }

    /**
     * @return array<string>
     */
    public function getDietaryPatterns(): array
    {
        return $this->dietaryPatterns;
    }

    /**
     * @return array{calories?: int, protein_grams?: float, carbs_grams?: float, fat_grams?: float, fiber_grams?: float, sodium_mg?: int}
     */
    public function getNutritionalData(): array
    {
        return $this->nutritionalData;
    }

    public function isDeleted(): bool
    {
        return $this->isDeleted;
    }

    // Apply methods

    protected function applyRecipeCreated(RecipeCreated $event): void
    {
        $this->tenantId = $event->tenantId;
        $this->categoryId = $event->categoryId;
        $this->name = $event->name;
        $this->description = $event->description;
        $this->basePriceCents = $event->basePriceCents;
        $this->currency = $event->currency;
        $this->allergens = $event->allergens;
        $this->dietaryPatterns = $event->dietaryPatterns;
    }

    protected function applyRecipeUpdated(RecipeUpdated $event): void
    {
        if ($event->categoryId !== null) {
            $this->categoryId = $event->categoryId;
        }
        if ($event->name !== null) {
            $this->name = $event->name;
        }
        if ($event->description !== null) {
            $this->description = $event->description;
        }
        if ($event->basePriceCents !== null) {
            $this->basePriceCents = $event->basePriceCents;
        }
        if ($event->currency !== null) {
            $this->currency = $event->currency;
        }
    }

    protected function applyRecipeImageUploaded(RecipeImageUploaded $event): void
    {
        $this->originalImagePath = $event->originalPath;
        $this->imagePaths = $event->imagePaths;
    }

    protected function applyNutritionalDataSet(NutritionalDataSet $event): void
    {
        $this->nutritionalData = array_filter([
            'calories' => $event->calories,
            'protein_grams' => $event->proteinGrams,
            'carbs_grams' => $event->carbsGrams,
            'fat_grams' => $event->fatGrams,
            'fiber_grams' => $event->fiberGrams,
            'sodium_mg' => $event->sodiumMg,
        ], fn ($value) => $value !== null);
    }

    protected function applyAllergensTagged(AllergensTagged $event): void
    {
        $this->allergens = $event->allergens;
    }

    protected function applyDietaryPatternsTagged(DietaryPatternsTagged $event): void
    {
        $this->dietaryPatterns = $event->dietaryPatterns;
    }

    protected function applyModifierGroupCreated(ModifierGroupCreated $event): void
    {
        $this->modifierGroups[$event->modifierGroupId] = [
            'name' => $event->name,
            'is_required' => $event->isRequired,
            'sort_order' => $event->sortOrder,
            'modifiers' => [],
        ];
    }

    protected function applyModifierAdded(ModifierAdded $event): void
    {
        $this->modifierGroups[$event->modifierGroupId]['modifiers'][$event->modifierId] = [
            'name' => $event->name,
            'price_adjustment_cents' => $event->priceAdjustmentCents,
            'sort_order' => $event->sortOrder,
        ];
    }

    protected function applyModifierUpdated(ModifierUpdated $event): void
    {
        foreach ($this->modifierGroups as &$group) {
            if (isset($group['modifiers'][$event->modifierId])) {
                if ($event->name !== null) {
                    $group['modifiers'][$event->modifierId]['name'] = $event->name;
                }
                if ($event->priceAdjustmentCents !== null) {
                    $group['modifiers'][$event->modifierId]['price_adjustment_cents'] = $event->priceAdjustmentCents;
                }
                break;
            }
        }
    }

    protected function applyModifiersReordered(ModifiersReordered $event): void
    {
        foreach ($event->modifierOrder as $modifierId => $sortOrder) {
            if (isset($this->modifierGroups[$event->modifierGroupId]['modifiers'][$modifierId])) {
                $this->modifierGroups[$event->modifierGroupId]['modifiers'][$modifierId]['sort_order'] = $sortOrder;
            }
        }
    }

    protected function applyModifierRemoved(ModifierRemoved $event): void
    {
        unset($this->modifierGroups[$event->modifierGroupId]['modifiers'][$event->modifierId]);
    }

    protected function applyModifierGroupDeleted(ModifierGroupDeleted $event): void
    {
        unset($this->modifierGroups[$event->modifierGroupId]);
    }

    protected function applyRecipeDeleted(RecipeDeleted $event): void
    {
        $this->isDeleted = true;
    }

    // Assertions

    private function assertNotDeleted(): void
    {
        if ($this->isDeleted) {
            throw new \DomainException('Cannot perform action on deleted recipe.');
        }
    }

    private function assertModifierGroupExists(string $modifierGroupId): void
    {
        if (! isset($this->modifierGroups[$modifierGroupId])) {
            throw new \DomainException("Modifier group {$modifierGroupId} does not exist.");
        }
    }

    private function assertModifierExists(string $modifierId): void
    {
        foreach ($this->modifierGroups as $group) {
            if (isset($group['modifiers'][$modifierId])) {
                return;
            }
        }

        throw new \DomainException("Modifier {$modifierId} does not exist.");
    }

    private function assertModifierInGroup(string $modifierGroupId, string $modifierId): void
    {
        if (! isset($this->modifierGroups[$modifierGroupId]['modifiers'][$modifierId])) {
            throw new \DomainException("Modifier {$modifierId} does not belong to group {$modifierGroupId}.");
        }
    }
}
