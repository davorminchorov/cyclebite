<?php

declare(strict_types=1);

namespace CycleBite\Catalog\SetNutritionalData;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for setting nutritional data.
 */
final class SetNutritionalDataRequest extends FormRequest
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
            'calories' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:10000'],
            'protein_grams' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:500'],
            'carbs_grams' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:500'],
            'fat_grams' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:500'],
            'fiber_grams' => ['sometimes', 'nullable', 'numeric', 'min:0', 'max:100'],
            'sodium_mg' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:10000'],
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
            'calories.min' => 'Calories cannot be negative.',
            'calories.max' => 'Calories value seems unrealistic.',
            'protein_grams.min' => 'Protein cannot be negative.',
            'carbs_grams.min' => 'Carbohydrates cannot be negative.',
            'fat_grams.min' => 'Fat cannot be negative.',
            'fiber_grams.min' => 'Fiber cannot be negative.',
            'sodium_mg.min' => 'Sodium cannot be negative.',
        ];
    }
}
