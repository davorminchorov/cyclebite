<?php

declare(strict_types=1);

namespace CycleBite\Catalog\SearchRecipes;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for recipe search.
 */
final class SearchRecipesRequest extends FormRequest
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
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category_id' => ['sometimes', 'nullable', 'string'],
            'exclude_allergens' => ['sometimes', 'array'],
            'exclude_allergens.*' => ['string', 'max:50'],
            'dietary_patterns' => ['sometimes', 'array'],
            'dietary_patterns.*' => ['string', 'max:50'],
            'min_price_cents' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'max_price_cents' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
