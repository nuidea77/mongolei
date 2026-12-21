<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\App;

/**
 * Columns listed in $translatable hold {"en": .., "de": .., "ko": ..}.
 * $model->tr('title') gives the text in the current language, falling back to English.
 */
trait HasTranslations
{
    public const LOCALES = ['en', 'de', 'ko'];

    public function initializeHasTranslations(): void
    {
        foreach ($this->translatable as $field) {
            $this->casts[$field] = 'array';
        }
    }

    public function tr(string $field, ?string $locale = null): string
    {
        $value = $this->getAttribute($field);
        if (! is_array($value)) {
            return (string) $value;
        }
        $locale ??= App::getLocale();

        return (string) (($value[$locale] ?? '') !== '' ? $value[$locale] : ($value['en'] ?? ''));
    }

    /** the text of one language only, without falling back (for the admin forms) */
    public function trRaw(string $field, string $locale): string
    {
        $value = $this->getAttribute($field);

        return is_array($value) ? (string) ($value[$locale] ?? '') : '';
    }
}
