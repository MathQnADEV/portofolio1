<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $this->get(route('login'))->assertOk();
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticatedAs($user);
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('a failed login does not reveal whether the email is registered', function (string $email) {
    User::factory()->create(['email' => 'admin@example.com']);

    $this->post(route('login.store'), ['email' => $email, 'password' => 'wrong-password'])
        ->assertSessionHasErrors(['email' => __('auth.failed')]);

    $this->assertGuest();
})->with([
    'registered email' => 'admin@example.com',
    'unknown email' => 'stranger@example.com',
]);

test('users can logout', function () {
    $response = $this->actingAs(User::factory()->create())->post(route('logout'));

    $response->assertRedirect(route('home'));
    $this->assertGuest();
});

test('the sixth attempt within a minute is refused even with the right password', function () {
    $user = User::factory()->create();

    foreach (range(1, 5) as $attempt) {
        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong-password']);
    }

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->travel(61)->seconds();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    $this->assertAuthenticatedAs($user);
});

test('one address cannot keep guessing by switching emails', function () {
    $user = User::factory()->create();

    foreach (range(1, 20) as $attempt) {
        $this->post(route('login.store'), ['email' => "guess{$attempt}@example.com", 'password' => 'wrong-password']);
    }

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('other devices are signed out after the password changes', function () {
    $user = User::factory()->create();

    $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password']);
    $this->get(route('dashboard'))->assertOk();

    $user->update(['password' => 'changed-elsewhere']);
    auth()->forgetGuards();

    $this->get(route('dashboard'))->assertRedirect(route('login'));
});
