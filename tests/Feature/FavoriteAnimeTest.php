<?php

use App\Models\FavoriteAnime;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function animeForm(array $changes = []): array
{
    return array_replace([
        'title' => ['id' => 'Overlord', 'en' => '', 'ja' => 'オーバーロード'],
        'reason' => ['id' => 'Dunianya digarap serius.', 'en' => '', 'ja' => ''],
        'official_url' => 'https://example.com',
    ], $changes);
}

test('an anime is stored as a draft with its reason and official link', function () {
    $this->post(route('general.animes.store'), animeForm())->assertSessionHasNoErrors();

    $anime = FavoriteAnime::query()->sole();

    expect($anime->isPublished())->toBeFalse()
        ->and($anime->title->toArray())->toBe(['id' => 'Overlord', 'en' => '', 'ja' => 'オーバーロード'])
        ->and($anime->official_url)->toBe('https://example.com');
});

test('the reason and the official link are required', function (array $changes, string $field) {
    $this->post(route('general.animes.store'), animeForm($changes))->assertSessionHasErrors($field);
})->with([
    'no reason' => [['reason' => ['id' => '']], 'reason.id'],
    'no link' => [['official_url' => ''], 'official_url'],
    'link that runs a script' => [['official_url' => 'javascript:alert(1)'], 'official_url'],
]);

test('animes can be reordered, published, and deleted', function () {
    [$a, $b] = FavoriteAnime::factory()->count(2)->create()->all();

    $this->put(route('general.animes.reorder'), ['ids' => [$a->id, $b->id]])->assertSessionHasNoErrors();
    $this->put(route('general.animes.publish', $a));

    $this->get(route('general.animes.index'))->assertInertia(fn (Assert $page) => $page
        ->component('general/animes/index')
        ->where('animes.0.id', $a->id)
        ->where('animes.0.isPublished', true)
        ->where('animes.1.id', $b->id));

    $this->delete(route('general.animes.unpublish', $a));
    $this->delete(route('general.animes.destroy', $b));

    expect(FavoriteAnime::query()->published()->count())->toBe(0)
        ->and(FavoriteAnime::query()->pluck('id')->all())->toBe([$a->id]);
});
