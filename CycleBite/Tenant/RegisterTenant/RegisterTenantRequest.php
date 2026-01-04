<?php

declare(strict_types=1);

namespace CycleBite\Tenant\RegisterTenant;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for tenant registration.
 */
final class RegisterTenantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Tenant registration is typically done during onboarding
        // or by super admins. Adjust authorization as needed.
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
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'timezone' => ['sometimes', 'string', 'timezone:all'],
            'locale' => ['sometimes', 'string', 'in:en,es,fr,de,it,pt,nl,ja,zh,ko'],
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
            'name.required' => 'Organization name is required.',
            'name.min' => 'Organization name must be at least 2 characters.',
            'timezone.timezone' => 'Please provide a valid timezone.',
            'locale.in' => 'The selected language is not supported.',
        ];
    }
}
