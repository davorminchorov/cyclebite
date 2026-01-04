<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when nutritional data is set for a recipe.
 */
final class NutritionalDataSet extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly ?int $calories,
        public readonly ?float $proteinGrams,
        public readonly ?float $carbsGrams,
        public readonly ?float $fatGrams,
        public readonly ?float $fiberGrams,
        public readonly ?int $sodiumMg,
        public readonly string $setAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            calories: $payload['calories'] ?? null,
            proteinGrams: $payload['protein_grams'] ?? null,
            carbsGrams: $payload['carbs_grams'] ?? null,
            fatGrams: $payload['fat_grams'] ?? null,
            fiberGrams: $payload['fiber_grams'] ?? null,
            sodiumMg: $payload['sodium_mg'] ?? null,
            setAt: $payload['set_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'calories' => $this->calories,
            'protein_grams' => $this->proteinGrams,
            'carbs_grams' => $this->carbsGrams,
            'fat_grams' => $this->fatGrams,
            'fiber_grams' => $this->fiberGrams,
            'sodium_mg' => $this->sodiumMg,
            'set_at' => $this->setAt,
        ];
    }
}
