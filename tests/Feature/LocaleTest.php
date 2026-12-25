<?php

use App\Enums\Locale;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SetLocale;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Inertia\Testing\AssertableInertia as Assert;

test('the first visit follows the browser language', function (string $header, string $expected) {
    $this->withServerVariables(['HTTP_ACCEPT_LANGUAGE' => $header])
        ->get('/')
        ->assertRedirect("/{$expected}");
})->with([
    'indonesian with a region' => ['id-ID,id;q=0.9,en-US;q=0.8,en;q=0.7', 'id'],
    'english' => ['en-GB,en;q=0.9', 'en'],
    'japanese' => ['ja', 'ja'],
    'second choice is available' => ['fr-FR,fr;q=0.9,ja;q=0.5', 'ja'],
    'highest preference is not written first' => ['en;q=0.3,id;q=0.9', 'id'],
    'nothing we offer' => ['fr-FR,fr;q=0.9', 'en'],
    'no preference' => ['*', 'en'],
    'header is missing' => ['', 'en'],
]);

test('the language picked earlier wins over the browser language', function () {
    $this->withServerVariables(['HTTP_ACCEPT_LANGUAGE' => 'en'])
        ->withUnencryptedCookie(Locale::Cookie, 'ja')
        ->get('/')
        ->assertRedirect('/ja');
});

test('a tampered language cookie is ignored', function (mixed $value) {
    // Sent directly because the cookie helpers only accept strings.
    $this->call('GET', '/', cookies: [Locale::Cookie => $value], server: ['HTTP_ACCEPT_LANGUAGE' => 'id'])
        ->assertRedirect('/id');
})->with([
    'unknown language' => ['fr'],
    'empty' => [''],
    'list' => [['ja']],
    'path' => ['../admin'],
]);

test('caches keep the redirect apart per visitor language', function () {
    expect($this->get('/')->baseResponse->getVary())->toContain('Accept-Language', 'Cookie');
});

test('leaving the admin panel loads the public site from scratch', function () {
    $this->withUnencryptedCookie(Locale::Cookie, 'ja')
        ->get('/', [
            'X-Inertia' => 'true',
            'X-Inertia-Version' => app(HandleInertiaRequests::class)->version(request()),
        ])
        ->assertStatus(409)
        ->assertHeader('X-Inertia-Location', route('site.home', ['locale' => 'ja']));
});

test('a public page declares its language and links to the other versions', function (string $locale) {
    $response = $this->get("/{$locale}")
        ->assertOk()
        ->assertSee('<html lang="'.$locale.'">', false)
        ->assertSee('<link rel="canonical" href="'.url($locale).'">', false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('en').'">', false)
        ->assertInertia(fn (Assert $page) => $page
            ->component('site/home')
            ->where('locale.current', $locale)
            ->where('translations.home.title', __('site.home.title', locale: $locale)));

    foreach (['id', 'en', 'ja'] as $other) {
        $response->assertSee('<link rel="alternate" hreflang="'.$other.'" href="'.url($other).'">', false);
    }
})->with(['id', 'en', 'ja']);

test('the language links keep the visitor on the same page', function () {
    Route::prefix('{locale}')
        ->middleware(['web', SetLocale::class])
        ->get('/_test/{slug}', fn (string $slug) => inertia('site/home', ['slug' => $slug]));

    $this->get('/id/_test/ekspor-in')
        ->assertInertia(fn (Assert $page) => $page
            ->where('slug', 'ekspor-in')
            ->where('locale.options.2.code', 'ja')
            ->where('locale.options.2.url', url('ja/_test/ekspor-in')));
});

test('a language we do not offer is not found', function (string $address) {
    $this->get($address)->assertNotFound();
})->with(['/fr', '/ID', '/en-US']);

test('the admin panel stays in indonesian', function () {
    $this->withServerVariables(['HTTP_ACCEPT_LANGUAGE' => 'ja'])
        ->withUnencryptedCookie(Locale::Cookie, 'ja')
        ->actingAs(User::factory()->create())
        ->get(route('dashboard'))
        ->assertSee('<html lang="id">', false)
        ->assertDontSee('hreflang')
        ->assertInertia(fn (Assert $page) => $page->missing('locale')->missing('translations'));
});

test('every text exists in all three languages', function (string $file) {
    $keys = fn (Locale $locale): array => array_keys(Arr::dot(require lang_path("{$locale->value}/{$file}.php")));
    $source = $keys(Locale::Source);

    foreach (Locale::cases() as $locale) {
        expect($keys($locale))->toBe($source);

        foreach (Arr::dot(require lang_path("{$locale->value}/{$file}.php")) as $key => $text) {
            expect($text)->toBeString()->not->toBeEmpty("{$locale->value}/{$file}.{$key}");
        }
    }
})->with(['site', 'errors']);

test('every text used by the pages is defined', function () {
    $used = collect(File::allFiles(resource_path('js')))
        ->filter(fn (SplFileInfo $file) => in_array($file->getExtension(), ['ts', 'tsx'], true))
        ->flatMap(function (SplFileInfo $file) {
            preg_match_all('/\bt\(\s*[\'"]([\w.]+)[\'"]/', File::get($file->getPathname()), $matches);

            return $matches[1];
        })
        ->unique();

    expect($used)->toContain('home.tagline')
        ->and($used->reject(fn (string $key) => is_string(__("site.{$key}")) && trans()->has("site.{$key}"))->values()->all())->toBe([]);
});
