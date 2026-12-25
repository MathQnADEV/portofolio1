<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('admin:create makes the account with a hashed password', function () {
    $this->artisan('admin:create')
        ->expectsQuestion('Nama', 'Shaquille')
        ->expectsQuestion('Email', 'Admin@Example.com')
        ->expectsQuestion('Sandi', 'a-long-password')
        ->expectsQuestion('Ulangi sandinya', 'a-long-password')
        ->assertSuccessful();

    $admin = User::sole();

    expect($admin->email)->toBe('admin@example.com')
        ->and(Hash::check('a-long-password', $admin->password))->toBeTrue();
});

test('admin:create refuses to make a second account', function () {
    User::factory()->create();

    $this->artisan('admin:create')->assertFailed();

    expect(User::count())->toBe(1);
});

test('admin:recover replaces the password and turns off two factor', function () {
    $admin = User::factory()->withTwoFactor('ADUMJO5634NPDEKW')->create(['remember_token' => 'old-token']);

    $this->artisan('admin:recover')
        ->expectsQuestion("Sandi baru untuk {$admin->email}", 'a-new-password')
        ->expectsQuestion('Ulangi sandinya', 'a-new-password')
        ->assertSuccessful();

    $admin->refresh();

    expect(Hash::check('a-new-password', $admin->password))->toBeTrue()
        ->and($admin->hasEnabledTwoFactorAuthentication())->toBeFalse()
        ->and($admin->remember_token)->not->toBe('old-token');
});

test('admin:recover fails when there is no account yet', function () {
    $this->artisan('admin:recover')->assertFailed();
});
