<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureSettings;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for configuring tenant settings.
 */
final class ConfigureSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Requires tenant admin or owner permissions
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
            'timezone' => ['sometimes', 'nullable', 'string', 'timezone:all'],
            'locale' => ['sometimes', 'nullable', 'string', 'in:en,es,fr,de,it,pt,nl,ja,zh,ko'],
            'settings' => ['sometimes', 'array'],
            'settings.order_window' => ['sometimes', 'array'],
            'settings.order_window.cutoff_hours_before' => ['sometimes', 'integer', 'min:0', 'max:168'],
            'settings.currency' => ['sometimes', 'string', 'size:3'],
            'settings.date_format' => ['sometimes', 'string', 'in:Y-m-d,d/m/Y,m/d/Y,d-m-Y'],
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
            'timezone.timezone' => 'Please provide a valid timezone.',
            'locale.in' => 'The selected language is not supported.',
            'settings.order_window.cutoff_hours_before.max' => 'Cutoff cannot be more than 168 hours (1 week).',
            'settings.currency.size' => 'Currency must be a 3-letter ISO code.',
        ];
    }
}
