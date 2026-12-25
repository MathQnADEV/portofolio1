<?php

namespace App\Concerns;

use App\Enums\Locale;
use App\Rules\WithoutPhoneNumber;

trait TranslationRules
{
    /**
     * Aturan untuk satu isian tiga bahasa. Hanya versi Indonesia yang wajib. Bila seluruh isiannya boleh
     * kosong, versi Indonesia tetap wajib begitu terjemahannya diisi.
     *
     * Semua isian ini tampil ke umum, jadi tidak boleh memuat nomor telepon.
     *
     * @return array<string, list<string|WithoutPhoneNumber>>
     */
    protected function translationRules(string $field, int $max, bool $required = true): array
    {
        $codes = array_column(Locale::cases(), 'value');
        $translations = array_map(
            fn (string $code): string => "{$field}.{$code}",
            array_diff($codes, [Locale::Source->value]),
        );

        $rules = [$field => [$required ? 'required' : 'nullable', 'array:'.implode(',', $codes)]];

        foreach ($codes as $code) {
            $rules["{$field}.{$code}"] = [
                ...match (true) {
                    $code !== Locale::Source->value => ['nullable'],
                    $required => ['required'],
                    default => ['nullable', 'required_with:'.implode(',', $translations)],
                },
                'string',
                "max:{$max}",
                new WithoutPhoneNumber,
            ];
        }

        return $rules;
    }
}
