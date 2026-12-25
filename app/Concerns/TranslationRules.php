<?php

namespace App\Concerns;

use App\Enums\Locale;
use App\Rules\WithoutPhoneNumber;

trait TranslationRules
{
    /**
     * Aturan untuk satu isian tiga bahasa. Hanya versi Indonesia yang wajib.
     *
     * Semua isian ini tampil ke umum, jadi tidak boleh memuat nomor telepon.
     *
     * @return array<string, list<string|WithoutPhoneNumber>>
     */
    protected function translationRules(string $field, int $max): array
    {
        $rules = [$field => ['required', 'array:'.implode(',', array_column(Locale::cases(), 'value'))]];

        foreach (Locale::cases() as $locale) {
            $rules["{$field}.{$locale->value}"] = [
                $locale === Locale::Source ? 'required' : 'nullable',
                'string',
                "max:{$max}",
                new WithoutPhoneNumber,
            ];
        }

        return $rules;
    }
}
