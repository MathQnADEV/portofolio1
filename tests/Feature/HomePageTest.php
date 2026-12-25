<?php

test('fonts are served from our own server', function () {
    $this->get(route('site.home', ['locale' => 'id']))
        ->assertOk()
        ->assertSee('JetBrains Mono')
        ->assertDontSee('fonts.googleapis.com')
        ->assertDontSee('fonts.gstatic.com');
});

test('the japanese font is only declared on japanese pages', function (string $locale, bool $declared) {
    $response = $this->get(route('site.home', ['locale' => $locale]))->assertOk();

    $declared
        ? $response->assertSee('M PLUS 1 Code')
        : $response->assertDontSee('M PLUS 1 Code');
})->with([
    'indonesian' => ['id', false],
    'english' => ['en', false],
    'japanese' => ['ja', true],
]);
