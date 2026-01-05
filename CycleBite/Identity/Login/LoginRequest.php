<?php

declare(strict_types=1);

namespace CycleBite\Identity\Login;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request validation for login.
 */
class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Public endpoint
    }

    /**
     * Prepare the data for validation.
     *
     * Unwraps JSON:API format if present.
     */
    protected function prepareForValidation(): void
    {
        if ($this->has('data.attributes')) {
            $this->merge($this->input('data.attributes'));
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email',
            ],
            'password' => [
                'required',
                'string',
            ],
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
            'email.required' => 'Email is required.',
            'email.email' => 'Please provide a valid email address.',
            'password.required' => 'Password is required.',
        ];
    }
}
