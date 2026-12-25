<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Inertia\Testing\AssertableInertia as Assert;
use Laravel\Fortify\Fortify;
use PragmaRX\Google2FA\Google2FA;

test('security page asks for the password again', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('security.edit'))
        ->assertRedirect(route('password.confirm'));
});

test('two factor can be turned on after confirming a code', function () {
    $user = User::factory()->create();
    $this->actingAs($user)->withSession(['auth.password_confirmed_at' => time()]);

    $this->get(route('security.edit'))->assertInertia(fn (Assert $page) => $page
        ->component('settings/security')
        ->where('twoFactorEnabled', false)
        ->where('twoFactorSetup', null));

    $this->post(route('two-factor.enable'));
    $secret = Fortify::currentEncrypter()->decrypt($user->refresh()->two_factor_secret);

    $this->get(route('security.edit'))->assertInertia(fn (Assert $page) => $page
        ->where('twoFactorEnabled', false)
        ->where('twoFactorSetup.secret', $secret));

    $this->post(route('two-factor.confirm'), ['code' => app(Google2FA::class)->getCurrentOtp($secret)])
        ->assertSessionHasNoErrors();

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();
});

test('recovery codes are only sent when asked for', function () {
    $user = User::factory()->withTwoFactor('ADUMJO5634NPDEKW', 'code-one', 'code-two')->create();

    $this->actingAs($user)
        ->withSession(['auth.password_confirmed_at' => time()])
        ->get(route('security.edit'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('twoFactorEnabled', true)
            ->where('twoFactorSetup', null)
            ->missing('recoveryCodes')
            ->reloadOnly('recoveryCodes', fn (Assert $reload) => $reload
                ->where('recoveryCodes', ['code-one', 'code-two'])));
});

test('two factor cannot be turned off without confirming the password', function () {
    $user = User::factory()->withTwoFactor('ADUMJO5634NPDEKW')->create();

    $this->actingAs($user)
        ->delete(route('two-factor.disable'))
        ->assertRedirect(route('password.confirm'));

    expect($user->refresh()->hasEnabledTwoFactorAuthentication())->toBeTrue();
});

test('password can be updated', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('security.edit'))
        ->put(route('user-password.update'), [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('security.edit'));

    expect(Hash::check('new-password', $user->refresh()->password))->toBeTrue();
});

test('correct password must be provided to update password', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->from(route('security.edit'))
        ->put(route('user-password.update'), [
            'current_password' => 'wrong-password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
        ->assertSessionHasErrors('current_password')
        ->assertRedirect(route('security.edit'));
});
