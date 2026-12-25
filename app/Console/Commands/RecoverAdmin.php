<?php

namespace App\Console\Commands;

use App\Concerns\AsksForAdminPassword;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;

#[Signature('admin:recover')]
#[Description('Mengganti sandi admin dan mematikan verifikasi dua langkah')]
class RecoverAdmin extends Command
{
    use AsksForAdminPassword;

    public function handle(DisableTwoFactorAuthentication $disableTwoFactor): int
    {
        $admin = User::query()->first();

        if ($admin === null) {
            $this->components->error('Belum ada akun admin. Buat dulu dengan `php artisan admin:create`.');

            return self::FAILURE;
        }

        // Token ingat-saya ikut diganti supaya perangkat lama tidak bisa masuk lagi.
        $admin->forceFill([
            'password' => $this->askForPassword("Sandi baru untuk {$admin->email}"),
            'remember_token' => Str::random(60),
        ])->save();

        $disableTwoFactor($admin);

        $this->components->info('Sandi diganti dan verifikasi dua langkah dimatikan. Nyalakan lagi setelah masuk.');

        return self::SUCCESS;
    }
}
