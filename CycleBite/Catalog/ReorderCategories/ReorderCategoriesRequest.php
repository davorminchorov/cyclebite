<?php

declare(strict_types=1);

namespace CycleBite\Catalog\ReorderCategories;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for category reordering.
 */
final class ReorderCategoriesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'categories' => ['required', 'array', 'min:1'],
            'categories.*.id' => ['required', 'string'],
            'categories.*.sort_order' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Get custom error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'categories.required' => 'Categories to reorder are required.',
            'categories.min' => 'At least one category must be provided.',
            'categories.*.id.required' => 'Category ID is required.',
            'categories.*.sort_order.required' => 'Sort order is required.',
            'categories.*.sort_order.min' => 'Sort order cannot be negative.',
        ];
    }

    /**
     * Convert the request to a category order map.
     *
     * @return array<string, int>
     */
    public function toCategoryOrder(): array
    {
        $order = [];

        foreach ($this->validated('categories', []) as $category) {
            $order[$category['id']] = (int) $category['sort_order'];
        }

        return $order;
    }
}
