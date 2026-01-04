<?php

declare(strict_types=1);

namespace CycleBite\Billing\AmendInvoice;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for amending an invoice.
 */
class AmendInvoiceRequest extends FormRequest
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
            'line_items' => ['required', 'array', 'min:1'],
            'line_items.*.id' => ['required', 'string'],
            'line_items.*.recipe_id' => ['required', 'string'],
            'line_items.*.description' => ['required', 'string', 'max:255'],
            'line_items.*.quantity' => ['required', 'integer', 'min:1'],
            'line_items.*.unit_price_cents' => ['required', 'integer', 'min:0'],
            'line_items.*.line_total_cents' => ['required', 'integer', 'min:0'],
            'subtotal_cents' => ['required', 'integer', 'min:0'],
            'total_cents' => ['required', 'integer', 'min:1'],
            'reason' => ['sometimes', 'nullable', 'string', 'max:500'],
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
            'line_items.required' => 'At least one line item is required.',
            'line_items.min' => 'At least one line item is required.',
            'total_cents.min' => 'Invoice total must be greater than zero.',
        ];
    }
}
