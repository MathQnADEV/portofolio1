<?php

use Inertia\Testing\AssertableInertia as Assert;

test('guests can open the home page', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('beranda'));
});

test('fonts are served from our own server', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('JetBrains Mono')
        ->assertDontSee('fonts.googleapis.com')
        ->assertDontSee('fonts.gstatic.com');
});

test('the japanese font is only declared on japanese pages', function (string $locale, bool $declared) {
    app()->setLocale($locale);

    $response = $this->get(route('home'))->assertOk();

    $declared
        ? $response->assertSee('M PLUS 1 Code')
        : $response->assertDontSee('M PLUS 1 Code');
})->with([
    'indonesian' => ['id', false],
    'english' => ['en', false],
    'japanese' => ['ja', true],
]);
