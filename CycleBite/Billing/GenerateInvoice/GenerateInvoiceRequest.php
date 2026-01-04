<?php

declare(strict_types=1);

namespace CycleBite\Billing\GenerateInvoice;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for generating an invoice.
 */
class GenerateInvoiceRequest extends FormRequest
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
            'order_id' => ['required', 'string', 'exists:orders,id'],
            'customer_id' => ['required', 'string', 'exists:customers,id'],
            'line_items' => ['required', 'array', 'min:1'],
            'line_items.*.id' => ['required', 'string'],
            'line_items.*.recipe_id' => ['required', 'string'],
            'line_items.*.description' => ['required', 'string', 'max:255'],
            'line_items.*.quantity' => ['required', 'integer', 'min:1'],
            'line_items.*.unit_price_cents' => ['required', 'integer', 'min:0'],
            'line_items.*.line_total_cents' => ['required', 'integer', 'min:0'],
            'subtotal_cents' => ['required', 'integer', 'min:0'],
            'total_cents' => ['required', 'integer', 'min:1'],
            'currency' => ['sometimes', 'string', 'size:3'],
            'due_days' => ['sometimes', 'integer', 'min:1', 'max:365'],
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
            'order_id.required' => 'An order ID is required.',
            'order_id.exists' => 'The specified order does not exist.',
            'customer_id.required' => 'A customer ID is required.',
            'customer_id.exists' => 'The specified customer does not exist.',
            'line_items.required' => 'At least one line item is required.',
            'line_items.min' => 'At least one line item is required.',
            'total_cents.min' => 'Invoice total must be greater than zero.',
        ];
    }
}
