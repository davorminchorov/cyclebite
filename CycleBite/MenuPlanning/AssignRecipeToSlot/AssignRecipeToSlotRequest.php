<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AssignRecipeToSlot;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for assigning a recipe to a slot.
 */
final class AssignRecipeToSlotRequest extends FormRequest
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
            'menu_day_id' => ['required', 'string'],
            'meal_period_id' => ['required', 'string'],
            'recipe_id' => ['required', 'string'],
            'sort_order' => ['sometimes', 'integer', 'min:0'],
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
            'menu_day_id.required' => 'Menu day is required.',
            'meal_period_id.required' => 'Meal period is required.',
            'recipe_id.required' => 'Recipe is required.',
            'sort_order.integer' => 'Sort order must be a whole number.',
            'sort_order.min' => 'Sort order cannot be negative.',
        ];
    }
}
