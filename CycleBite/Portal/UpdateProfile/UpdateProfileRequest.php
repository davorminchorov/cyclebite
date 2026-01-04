<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateProfile;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating customer profile through the portal.
 */
class UpdateProfileRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['sometimes', 'nullable', 'string', 'max:50'],
            'address' => ['sometimes', 'nullable', 'string', 'max:500'],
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
            'name.max' => 'Name must not exceed 255 characters.',
            'phone.max' => 'Phone number must not exceed 50 characters.',
            'address.max' => 'Address must not exceed 500 characters.',
        ];
    }
}
