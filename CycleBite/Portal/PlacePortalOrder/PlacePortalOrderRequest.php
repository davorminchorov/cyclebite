<?php

declare(strict_types=1);

namespace CycleBite\Portal\PlacePortalOrder;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for placing an order through the portal.
 */
class PlacePortalOrderRequest extends FormRequest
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
     * @return array<string, array<string>>
     */
    public function rules(): array
    {
        return [
            'cycle_menu_id' => ['nullable', 'string'],
            'order_date' => ['required', 'date', 'after_or_equal:today'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.recipe_id' => ['required', 'string'],
            'items.*.meal_period_id' => ['nullable', 'string'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.modifiers' => ['nullable', 'array'],
            'items.*.modifiers.*.modifier_group_id' => ['required_with:items.*.modifiers', 'string'],
            'items.*.modifiers.*.modifier_id' => ['required_with:items.*.modifiers', 'string'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'order_date.required' => 'Order date is required.',
            'order_date.after_or_equal' => 'Order date must be today or in the future.',
            'items.required' => 'Order must contain at least one item.',
            'items.min' => 'Order must contain at least one item.',
            'items.*.recipe_id.required' => 'Each item must have a recipe.',
            'items.*.quantity.required' => 'Each item must have a quantity.',
            'items.*.quantity.min' => 'Item quantity must be at least 1.',
        ];
    }
}
