<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateRecipe;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for recipe creation.
 */
final class CreateRecipeRequest extends FormRequest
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
            'category_id' => ['required', 'string'],
            'name' => ['required', 'string', 'min:1', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'base_price_cents' => ['sometimes', 'integer', 'min:0'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'allergens' => ['sometimes', 'array'],
            'allergens.*' => ['string', 'max:50'],
            'dietary_patterns' => ['sometimes', 'array'],
            'dietary_patterns.*' => ['string', 'max:50'],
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
            'category_id.required' => 'A category is required for the recipe.',
            'name.required' => 'Recipe name is required.',
            'name.min' => 'Recipe name cannot be empty.',
            'name.max' => 'Recipe name cannot exceed 255 characters.',
            'description.max' => 'Description cannot exceed 2000 characters.',
            'base_price_cents.integer' => 'Price must be a whole number in cents.',
            'base_price_cents.min' => 'Price cannot be negative.',
            'currency.size' => 'Currency must be a 3-letter code (e.g., USD).',
        ];
    }
}
