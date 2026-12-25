<?php

use App\Models\User;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Route::middleware('web')->get('/_test/{status}', fn (int $status) => abort($status));
});

test('expected errors show our own page', function (int $status) {
    $this->get("/_test/{$status}")
        ->assertStatus($status)
        ->assertInertia(fn (Assert $page) => $page
            ->component('error')
            ->where('status', $status)
            ->where('homeUrl', '/'));
})->with([403, 404, 429]);

test('an unknown address shows our own page', function () {
    $this->get('/alamat-yang-tidak-ada')
        ->assertNotFound()
        ->assertInertia(fn (Assert $page) => $page->component('error'));
});

test('the admin is sent back to the panel instead of the public site', function () {
    $this->actingAs(User::factory()->create())
        ->get('/_test/403')
        ->assertInertia(fn (Assert $page) => $page->where('homeUrl', route('dashboard', absolute: false)));
});

test('server errors hide their details unless debugging', function (int $status) {
    config(['app.debug' => false]);

    $this->get("/_test/{$status}")
        ->assertStatus($status)
        ->assertInertia(fn (Assert $page) => $page->component('error')->where('status', $status));
})->with([500, 503]);

test('an expired form returns to its page with a message', function () {
    Route::middleware('web')->post('/_test/expired', fn () => throw new TokenMismatchException);

    $this->from(route('login'))
        ->post('/_test/expired')
        ->assertRedirect(route('login'))
        ->assertInertiaFlash('toast.type', 'error');
});

test('json clients still receive json', function () {
    $this->getJson('/_test/404')->assertNotFound()->assertJsonStructure(['message']);
});
