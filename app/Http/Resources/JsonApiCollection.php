<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

/**
 * Base JSON:API resource collection.
 *
 * Formats collections according to JSON:API specification.
 */
class JsonApiCollection extends ResourceCollection
{
    /**
     * The resource class to use for each item.
     */
    protected ?string $resourceClass = null;

    /**
     * The resource type name.
     */
    protected string $type = 'items';

    /**
     * Create a new collection with the given resource class.
     *
     * @param mixed $resource
     * @param string $resourceClass
     */
    public static function collect($resource, string $resourceClass): self
    {
        $collection = new self([]);
        $collection->resourceClass = $resourceClass;
        $collection->collects = $resourceClass;
        $collection->resource = $collection->collectResource($resource);

        return $collection;
    }

    /**
     * The resource type for this collection.
     */
    protected function resourceType(): string
    {
        return $this->type;
    }

    /**
     * Transform the resource collection into a JSON:API compliant array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     *
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'links' => $this->paginationLinks($request),
            'meta' => $this->paginationMeta(),
        ];
    }

    /**
     * Get pagination links if the collection is paginated.
     *
     * @return array<string, string|null>
     */
    protected function paginationLinks(Request $request): array
    {
        if (! method_exists($this->resource, 'currentPage')) {
            return [
                'self' => "/api/v1/{$this->resourceType()}",
            ];
        }

        $baseUrl = "/api/v1/{$this->resourceType()}";

        return [
            'self' => $baseUrl.'?page='.$this->resource->currentPage(),
            'first' => $baseUrl.'?page=1',
            'last' => $baseUrl.'?page='.$this->resource->lastPage(),
            'prev' => $this->resource->currentPage() > 1
                ? $baseUrl.'?page='.($this->resource->currentPage() - 1)
                : null,
            'next' => $this->resource->hasMorePages()
                ? $baseUrl.'?page='.($this->resource->currentPage() + 1)
                : null,
        ];
    }

    /**
     * Get pagination meta data.
     *
     * @return array<string, int>
     */
    protected function paginationMeta(): array
    {
        if (! method_exists($this->resource, 'total')) {
            return [];
        }

        return [
            'total' => $this->resource->total(),
            'per_page' => $this->resource->perPage(),
            'current_page' => $this->resource->currentPage(),
            'last_page' => $this->resource->lastPage(),
        ];
    }

    /**
     * Customize the response for the resource.
     */
    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response): void
    {
        $response->header('Content-Type', 'application/vnd.api+json');
    }
}
