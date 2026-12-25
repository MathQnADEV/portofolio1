<?php

namespace App\Concerns;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;

trait AsksForAdminPassword
{
    /**
     * Sandi hanya diminta lewat isian tersembunyi, bukan argumen, supaya tidak tersimpan di riwayat terminal.
     */
    private function askForPassword(string $label): string
    {
        $password = password(
            label: $label,
            required: true,
            validate: fn (string $value): ?string => Validator::make(
                ['password' => $value],
                ['password' => ['string', Password::default()]],
            )->errors()->first('password') ?: null,
            hint: 'Tidak terlihat saat diketik.',
        );

        password(
            label: 'Ulangi sandinya',
            required: true,
            validate: fn (string $value): ?string => $value === $password ? null : 'Sandinya tidak sama.',
        );

        return $password;
    }
}
