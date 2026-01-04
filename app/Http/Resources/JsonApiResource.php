<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Base JSON:API resource.
 *
 * Formats resources according to JSON:API specification.
 * https://jsonapi.org/format/
 */
abstract class JsonApiResource extends JsonResource
{
    /**
     * The resource type (e.g., 'recipes', 'categories').
     */
    abstract protected function resourceType(): string;

    /**
     * The resource attributes.
     *
     * @return array<string, mixed>
     */
    abstract protected function resourceAttributes(Request $request): array;

    /**
     * The resource relationships (links only per JSON:API spec).
     *
     * @return array<string, array{links: array{related: string}}>
     */
    protected function resourceRelationships(Request $request): array
    {
        return [];
    }

    /**
     * The resource meta data.
     *
     * @return array<string, mixed>
     */
    protected function resourceMeta(Request $request): array
    {
        return [];
    }

    /**
     * Transform the resource into a JSON:API compliant array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'type' => $this->resourceType(),
            'id' => (string) $this->resource->id,
            'attributes' => $this->filterAttributes(
                $this->resourceAttributes($request),
                $request
            ),
        ];

        $relationships = $this->resourceRelationships($request);
        if (! empty($relationships)) {
            $data['relationships'] = $relationships;
        }

        $meta = $this->resourceMeta($request);
        if (! empty($meta)) {
            $data['meta'] = $meta;
        }

        return $data;
    }

    /**
     * Filter attributes based on sparse fieldsets.
     *
     * @param array<string, mixed> $attributes
     *
     * @return array<string, mixed>
     */
    protected function filterAttributes(array $attributes, Request $request): array
    {
        $fields = $request->query('fields');

        if (! $fields || ! isset($fields[$this->resourceType()])) {
            return $attributes;
        }

        $requestedFields = explode(',', $fields[$this->resourceType()]);

        return array_intersect_key(
            $attributes,
            array_flip($requestedFields)
        );
    }

    /**
     * Create a relationship link.
     *
     * @return array{links: array{related: string}}
     */
    protected function relationshipLink(string $relatedType, string $relatedId): array
    {
        return [
            'links' => [
                'related' => "/api/v1/{$relatedType}/{$relatedId}",
            ],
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
            'links' => [
                'self' => "/api/v1/{$this->resourceType()}/{$this->resource->id}",
            ],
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
