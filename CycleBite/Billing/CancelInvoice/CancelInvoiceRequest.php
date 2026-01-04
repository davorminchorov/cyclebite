<?php

declare(strict_types=1);

namespace CycleBite\Billing\CancelInvoice;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for cancelling an invoice.
 */
class CancelInvoiceRequest extends FormRequest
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
            'reason' => ['sometimes', 'nullable', 'string', 'max:500'],
        ];
    }
}
