<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\App;

/**
 * Service for handling model translations stored in JSON columns.
 *
 * Translations are stored in a JSON column on the model with the structure:
 * {
 *   "en": { "name": "English name", "description": "..." },
 *   "es": { "name": "Spanish name", "description": "..." }
 * }
 */
class TranslationService
{
    private string $fallbackLocale;

    public function __construct()
    {
        $this->fallbackLocale = config('app.fallback_locale', 'en');
    }

    /**
     * Get a translated attribute value from a model.
     *
     * @param Model $model The model with a 'translations' JSON column
     * @param string $key The attribute key to translate
     * @param string|null $locale The locale (defaults to app locale)
     */
    public function get(Model $model, string $key, ?string $locale = null): ?string
    {
        $locale = $locale ?? App::getLocale();
        $translations = $model->getAttribute('translations') ?? [];

        // Try requested locale
        if (isset($translations[$locale][$key])) {
            return $translations[$locale][$key];
        }

        // Try fallback locale
        if ($locale !== $this->fallbackLocale && isset($translations[$this->fallbackLocale][$key])) {
            return $translations[$this->fallbackLocale][$key];
        }

        // Return the base attribute value
        return $model->getAttribute($key);
    }

    /**
     * Set a translated value on a model.
     *
     * @param Model $model The model with a 'translations' JSON column
     * @param string $key The attribute key to translate
     * @param string $value The translated value
     * @param string|null $locale The locale (defaults to app locale)
     */
    public function set(Model $model, string $key, string $value, ?string $locale = null): void
    {
        $locale = $locale ?? App::getLocale();
        $translations = $model->getAttribute('translations') ?? [];

        if (! isset($translations[$locale])) {
            $translations[$locale] = [];
        }

        $translations[$locale][$key] = $value;
        $model->setAttribute('translations', $translations);
    }

    /**
     * Get all translations for a specific attribute.
     *
     * @return array<string, string> Locale => value mapping
     */
    public function getAll(Model $model, string $key): array
    {
        $translations = $model->getAttribute('translations') ?? [];
        $result = [];

        foreach ($translations as $locale => $values) {
            if (isset($values[$key])) {
                $result[$locale] = $values[$key];
            }
        }

        return $result;
    }

    /**
     * Check if a translation exists.
     */
    public function has(Model $model, string $key, ?string $locale = null): bool
    {
        $locale = $locale ?? App::getLocale();
        $translations = $model->getAttribute('translations') ?? [];

        return isset($translations[$locale][$key]);
    }

    /**
     * Remove a translation.
     */
    public function remove(Model $model, string $key, ?string $locale = null): void
    {
        $locale = $locale ?? App::getLocale();
        $translations = $model->getAttribute('translations') ?? [];

        if (isset($translations[$locale][$key])) {
            unset($translations[$locale][$key]);

            if (empty($translations[$locale])) {
                unset($translations[$locale]);
            }

            $model->setAttribute('translations', $translations);
        }
    }

    /**
     * Get all available locales for a model.
     *
     * @return array<string>
     */
    public function getAvailableLocales(Model $model): array
    {
        return array_keys($model->getAttribute('translations') ?? []);
    }

    /**
     * Copy all translations from one model to another.
     */
    public function copyTranslations(Model $source, Model $target): void
    {
        $target->setAttribute('translations', $source->getAttribute('translations'));
    }
}
