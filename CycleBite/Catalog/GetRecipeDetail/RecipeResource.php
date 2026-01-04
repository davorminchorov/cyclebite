<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetRecipeDetail;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for recipe details.
 */
class RecipeResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'recipes';
    }

    /**
     * Get the resource ID.
     */
    public function id(): string
    {
        return $this->resource->id;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function attributes(): array
    {
        return [
            'name' => $this->resource->name,
            'description' => $this->resource->description,
            'base_price_cents' => $this->resource->base_price_cents,
            'currency' => $this->resource->currency,
            'allergens' => $this->resource->allergens ?? [],
            'dietary_patterns' => $this->resource->dietary_patterns ?? [],
            'nutritional_data' => $this->resource->nutritional_data,
            'image_paths' => $this->resource->image_paths,
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }

    /**
     * Get the relationships for the resource.
     *
     * @return array<string, mixed>
     */
    public function relationships(): array
    {
        return [
            'category' => [
                'data' => $this->resource->category ? [
                    'type' => 'categories',
                    'id' => $this->resource->category->id,
                ] : null,
            ],
            'modifier_groups' => [
                'data' => $this->resource->modifierGroups->map(fn ($group) => [
                    'type' => 'modifier_groups',
                    'id' => $group->id,
                ])->all(),
            ],
        ];
    }

    /**
     * Get the included resources.
     *
     * @return array<int, array<string, mixed>>
     */
    public function included(): array
    {
        $included = [];

        if ($this->resource->category) {
            $included[] = [
                'type' => 'categories',
                'id' => $this->resource->category->id,
                'attributes' => [
                    'name' => $this->resource->category->name,
                ],
            ];
        }

        foreach ($this->resource->modifierGroups as $group) {
            $included[] = [
                'type' => 'modifier_groups',
                'id' => $group->id,
                'attributes' => [
                    'name' => $group->name,
                    'is_required' => $group->is_required,
                    'sort_order' => $group->sort_order,
                ],
                'relationships' => [
                    'modifiers' => [
                        'data' => $group->modifiers->map(fn ($modifier) => [
                            'type' => 'modifiers',
                            'id' => $modifier->id,
                        ])->all(),
                    ],
                ],
            ];

            foreach ($group->modifiers as $modifier) {
                $included[] = [
                    'type' => 'modifiers',
                    'id' => $modifier->id,
                    'attributes' => [
                        'name' => $modifier->name,
                        'price_adjustment_cents' => $modifier->price_adjustment_cents,
                        'sort_order' => $modifier->sort_order,
                    ],
                ];
            }
        }

        return $included;
    }
}
