<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('the dashboard reports whether two factor authentication still needs to be turned on', function (array $state, bool $enabled) {
    $this->actingAs(User::factory()->create($state))
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('dashboard')
            ->where('twoFactorEnabled', $enabled));
})->with([
    'off' => [[], false],
    'waiting for the first code' => [['two_factor_secret' => 'secret'], false],
    'on' => [['two_factor_secret' => 'secret', 'two_factor_confirmed_at' => '2026-01-01'], true],
]);

test('only the account details shown on screen reach the browser', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('auth.user', ['name' => $user->name, 'email' => $user->email]));
});
