<?php

namespace App\Console\Commands;

use App\Concerns\AsksForAdminPassword;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function Laravel\Prompts\text;

#[Signature('admin:create')]
#[Description('Membuat satu-satunya akun admin')]
class CreateAdmin extends Command
{
    use AsksForAdminPassword;

    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->components->error('Akun admin sudah ada. Pakai `php artisan admin:recover` bila lupa sandinya.');

            return self::FAILURE;
        }

        $name = text(label: 'Nama', required: true);

        $email = text(
            label: 'Email',
            required: true,
            validate: fn (string $value): ?string => Validator::make(
                ['email' => $value],
                ['email' => ['email', 'max:255']],
            )->errors()->first('email') ?: null,
        );

        User::create([
            'name' => $name,
            'email' => Str::lower($email),
            'password' => $this->askForPassword('Sandi'),
        ]);

        $this->components->info('Akun admin dibuat. Masuk lewat '.route('login'));

        return self::SUCCESS;
    }
}
