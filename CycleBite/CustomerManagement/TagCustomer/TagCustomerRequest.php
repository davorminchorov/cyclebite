<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\TagCustomer;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for tagging a customer.
 */
class TagCustomerRequest extends FormRequest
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
            'tag' => ['required', 'string', 'max:50'],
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
            'tag.required' => 'Tag is required.',
        ];
    }
}
