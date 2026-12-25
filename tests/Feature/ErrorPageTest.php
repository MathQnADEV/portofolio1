<?php

use App\Enums\Locale;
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
            ->where('title', __("errors.{$status}.title", locale: 'en'))
            ->where('home.url', '/en'));
})->with([403, 404, 429]);

test('an unknown address shows our own page', function () {
    $this->get('/alamat-yang-tidak-ada')
        ->assertNotFound()
        ->assertInertia(fn (Assert $page) => $page->component('error'));
});

test('errors speak the language of the visitor', function (string $address, ?string $chosen, string $locale) {
    if ($chosen !== null) {
        $this->withUnencryptedCookie(Locale::Cookie, $chosen);
    }

    $this->get($address)
        ->assertNotFound()
        ->assertSee('<html lang="'.$locale.'">', false)
        ->assertInertia(fn (Assert $page) => $page
            ->where('title', __('errors.404.title', locale: $locale))
            ->where('home.url', "/{$locale}"));
})->with([
    'written in the address' => ['/ja/tidak-ada', 'id', 'ja'],
    'picked earlier' => ['/tidak-ada', 'id', 'id'],
    'from the browser' => ['/tidak-ada', null, 'en'],
]);

test('errors in the panel lead the admin back to it', function () {
    Route::middleware('web')->get('/admin/_test', fn () => abort(403));

    $this->withUnencryptedCookie(Locale::Cookie, 'ja')->get('/admin/_test')
        ->assertInertia(fn (Assert $page) => $page
            ->where('title', __('errors.403.title', locale: 'id'))
            ->where('home.url', '/'));

    $this->actingAs(User::factory()->create())->get('/admin/_test')
        ->assertInertia(fn (Assert $page) => $page->where('home.url', route('dashboard', absolute: false)));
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
