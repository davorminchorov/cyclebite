<?php

declare(strict_types=1);

namespace CycleBite\Ordering\RequestOrderModification;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for requesting an order modification.
 */
class RequestOrderModificationRequest extends FormRequest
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
            'change_request' => ['required', 'string', 'max:2000'],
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
            'change_request.required' => 'Please describe the requested changes.',
        ];
    }
}
