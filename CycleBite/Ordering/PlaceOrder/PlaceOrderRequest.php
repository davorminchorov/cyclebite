<?php

declare(strict_types=1);

namespace CycleBite\Ordering\PlaceOrder;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for placing an order.
 */
class PlaceOrderRequest extends FormRequest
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
            'customer_id' => ['required', 'string', 'exists:customers,id'],
            'cycle_menu_id' => ['nullable', 'integer', 'exists:cycle_menus,id'],
            'order_date' => ['required', 'date', 'date_format:Y-m-d'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.recipe_id' => ['required', 'string', 'exists:recipes,id'],
            'items.*.meal_period_id' => ['nullable', 'integer', 'exists:meal_periods,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'items.*.modifiers' => ['nullable', 'array'],
            'items.*.modifiers.*.modifier_group_id' => ['required_with:items.*.modifiers', 'string'],
            'items.*.modifiers.*.modifier_id' => ['required_with:items.*.modifiers', 'string', 'exists:modifiers,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Customer is required.',
            'customer_id.exists' => 'The selected customer does not exist.',
            'order_date.required' => 'Order date is required.',
            'order_date.date_format' => 'Order date must be in YYYY-MM-DD format.',
            'items.required' => 'At least one item is required.',
            'items.min' => 'At least one item is required.',
            'items.*.recipe_id.required' => 'Recipe is required for each item.',
            'items.*.recipe_id.exists' => 'The selected recipe does not exist.',
            'items.*.quantity.required' => 'Quantity is required for each item.',
            'items.*.quantity.min' => 'Quantity must be at least 1.',
        ];
    }
}
