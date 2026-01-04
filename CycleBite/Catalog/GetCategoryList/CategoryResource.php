<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetCategoryList;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for categories.
 */
class CategoryResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'categories';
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
            'sort_order' => $this->resource->sort_order,
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }
}
