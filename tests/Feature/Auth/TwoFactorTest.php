<?php

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

const TWO_FACTOR_SECRET = 'ADUMJO5634NPDEKW';

/**
 * Masuk dengan sandi yang benar, tetapi belum memasukkan kode.
 */
function passFirstStep(User $user): void
{
    test()->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertRedirect(route('two-factor.login'));

    test()->assertGuest();
}

test('the password alone is not enough once two factor is on', function () {
    passFirstStep(User::factory()->withTwoFactor(TWO_FACTOR_SECRET)->create());

    $this->get(route('two-factor.login'))->assertOk();
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('a valid code completes the login', function () {
    $user = User::factory()->withTwoFactor(TWO_FACTOR_SECRET)->create();
    passFirstStep($user);

    $this->post(route('two-factor.login.store'), [
        'code' => app(Google2FA::class)->getCurrentOtp(TWO_FACTOR_SECRET),
    ])->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('a wrong code is refused', function () {
    passFirstStep(User::factory()->withTwoFactor(TWO_FACTOR_SECRET)->create());

    $this->post(route('two-factor.login.store'), ['code' => 'abcdef'])
        ->assertSessionHasErrors('code');

    $this->assertGuest();
});

test('a recovery code works only once', function () {
    $user = User::factory()->withTwoFactor(TWO_FACTOR_SECRET, 'code-one', 'code-two')->create();

    passFirstStep($user);
    $this->post(route('two-factor.login.store'), ['recovery_code' => 'code-one']);
    $this->assertAuthenticatedAs($user);

    $this->post(route('logout'));

    passFirstStep($user);
    $this->post(route('two-factor.login.store'), ['recovery_code' => 'code-one'])
        ->assertSessionHasErrors('recovery_code');
    $this->assertGuest();
});

test('guessing codes is rate limited', function () {
    passFirstStep(User::factory()->withTwoFactor(TWO_FACTOR_SECRET)->create());

    foreach (range(1, 5) as $attempt) {
        $this->post(route('two-factor.login.store'), ['code' => 'abcdef']);
    }

    $this->post(route('two-factor.login.store'), [
        'code' => app(Google2FA::class)->getCurrentOtp(TWO_FACTOR_SECRET),
    ])->assertSessionHasErrors('code');

    $this->assertGuest();
});
