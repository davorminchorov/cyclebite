<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a recipe image is uploaded.
 */
final class RecipeImageUploaded extends DomainEvent
{
    /**
     * @param array<string, string> $imagePaths Keyed by size (e.g., 'thumbnail', 'medium', 'large')
     */
    public function __construct(
        public readonly string $recipeId,
        public readonly string $originalPath,
        public readonly array $imagePaths,
        public readonly string $uploadedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            originalPath: $payload['original_path'],
            imagePaths: $payload['image_paths'],
            uploadedAt: $payload['uploaded_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'original_path' => $this->originalPath,
            'image_paths' => $this->imagePaths,
            'uploaded_at' => $this->uploadedAt,
        ];
    }
}
