<?php

namespace App\Concerns;

use App\Enums\Locale;

trait TranslationRules
{
    /**
     * Aturan untuk satu isian tiga bahasa. Hanya versi Indonesia yang wajib.
     *
     * @return array<string, list<string>>
     */
    protected function translationRules(string $field, int $max): array
    {
        $rules = [$field => ['required', 'array:'.implode(',', array_column(Locale::cases(), 'value'))]];

        foreach (Locale::cases() as $locale) {
            $rules["{$field}.{$locale->value}"] = [
                $locale === Locale::Source ? 'required' : 'nullable',
                'string',
                "max:{$max}",
            ];
        }

        return $rules;
    }
}
