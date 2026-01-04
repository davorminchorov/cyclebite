<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerDirectory;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for customer directory listing.
 */
class CustomerDirectoryResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'customers';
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
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'tags' => $this->resource->tags ?? [],
            'has_dietary_restrictions' => ! empty($this->resource->allergens) || ! empty($this->resource->dietary_patterns),
            'cycle_menu_id' => $this->resource->cycle_menu_id,
            'created_at' => $this->resource->created_at?->toIso8601String(),
        ];
    }
}
