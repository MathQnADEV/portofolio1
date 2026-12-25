<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

/**
 * Nomor telepon tidak pernah tampil di situs (PRD bagian 2). CV diperiksa dengan pola yang sama di pdf.ts.
 */
class WithoutPhoneNumber implements ValidationRule
{
    /** Nomor ponsel Indonesia: 0812-3456-7890, +62 812 3456 7890, (62) 81234567890. */
    private const Pattern = '/(?<!\d)(?:\+?62|0)[\s.()-]*8(?:[\s.()-]*\d){8,11}(?!\d)/';

    /**
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && preg_match(self::Pattern, $value) === 1) {
            $fail(':Attribute memuat nomor telepon. Hapus nomornya, karena teks ini dibaca semua orang.');
        }
    }
}
