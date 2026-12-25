<?php

use App\Models\SiteProfile;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function siteProfileForm(array $changes = []): array
{
    return array_replace([
        'tagline' => ['id' => 'Saya membangun web.', 'en' => 'I build for the web.', 'ja' => ''],
        'about' => ['id' => 'Cerita saya.', 'en' => '', 'ja' => ''],
        'email' => 'halo@example.com',
        'linkedin_url' => 'https://www.linkedin.com/in/contoh',
        'github_url' => 'https://github.com/contoh',
    ], $changes);
}

test('the form is empty until it is saved for the first time', function () {
    $this->get(route('general.profile.edit'))->assertInertia(fn (Assert $page) => $page
        ->component('general/profile')
        ->where('profile.tagline', ['id' => '', 'en' => '', 'ja' => ''])
        ->where('profile.email', null));

    expect(SiteProfile::query()->count())->toBe(0);
});

test('there is only ever one profile', function () {
    $this->put(route('general.profile.update'), siteProfileForm())->assertSessionHasNoErrors();
    $this->put(route('general.profile.update'), siteProfileForm(['email' => 'baru@example.com', 'github_url' => '']))->assertSessionHasNoErrors();

    $profile = SiteProfile::query()->sole();

    expect($profile->email)->toBe('baru@example.com')
        ->and($profile->github_url)->toBeNull()
        ->and($profile->tagline->toArray())->toBe(['id' => 'Saya membangun web.', 'en' => 'I build for the web.', 'ja' => '']);
});

test('broken or misplaced contacts are refused', function (array $changes, string $field) {
    $this->put(route('general.profile.update'), siteProfileForm($changes))->assertSessionHasErrors($field);

    expect(SiteProfile::query()->count())->toBe(0);
})->with([
    'not an email' => [['email' => 'halo'], 'email'],
    'github in the linkedin field' => [['linkedin_url' => 'https://github.com/contoh'], 'linkedin_url'],
    'look-alike domain' => [['linkedin_url' => 'https://linkedin.com.example.org/in/x'], 'linkedin_url'],
    'link that runs a script' => [['github_url' => 'javascript:alert(1)'], 'github_url'],
]);

test('a phone number never gets into a public text', function (string $text, bool $allowed) {
    $response = $this->put(route('general.profile.update'), siteProfileForm(['about' => ['id' => 'Halo', 'en' => $text]]));

    $allowed ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('about.en');
})->with([
    'plain' => ['Call 081234567890', false],
    'with dashes' => ['Call 0812-3456-7890 now', false],
    'international' => ['+62 812 3456 7890', false],
    'in brackets' => ['(62) 812.3456.7890', false],
    'years' => ['From 2020 - 2024 I built 8 sites', true],
    'credential number' => ['Certificate 20812345678901', true],
    'money' => ['Rp 1.080.000.000 saved', true],
]);
