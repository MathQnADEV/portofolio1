<?php

use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function achievementForm(array $changes = []): array
{
    return array_replace([
        'name' => ['id' => 'Makassar Hackathon 2026', 'en' => '', 'ja' => ''],
        'result' => ['id' => 'Peringkat 9', 'en' => '9th place', 'ja' => '第9位'],
        'organizer' => 'DevFest Makassar',
        'year' => '2026',
        'is_team' => '1',
        'is_pinned' => '1',
        'certificate_id' => '',
        'proof_url' => 'https://example.com/pengumuman',
    ], $changes);
}

test('an achievement is stored as a draft above the older ones', function () {
    $older = Achievement::factory()->create();

    $this->post(route('achievements.store'), achievementForm())->assertSessionHasNoErrors();

    $achievement = Achievement::query()->inOrder()->first();

    expect($achievement->id)->not->toBe($older->id)
        ->and($achievement->isPublished())->toBeFalse()
        ->and($achievement->is_team)->toBeTrue()
        ->and($achievement->is_pinned)->toBeTrue()
        ->and($achievement->result->toArray())->toBe(['id' => 'Peringkat 9', 'en' => '9th place', 'ja' => '第9位'])
        ->and($achievement->certificate_id)->toBeNull();
});

test('incomplete or broken fields are refused', function (array $changes, string $field) {
    $this->post(route('achievements.store'), achievementForm($changes))->assertSessionHasErrors($field);

    expect(Achievement::query()->count())->toBe(0);
})->with([
    'no result' => [['result' => ['id' => '']], 'result.id'],
    'no organizer' => [['organizer' => ''], 'organizer'],
    'alone or team not chosen' => [['is_team' => ''], 'is_team'],
    'certificate that does not exist' => [['certificate_id' => '999'], 'certificate_id'],
    'link that runs a script' => [['proof_url' => 'javascript:alert(1)'], 'proof_url'],
]);

test('status and order cannot be changed through the content form', function () {
    $achievement = Achievement::factory()->create();
    $before = $achievement->only(['position', 'published_at']);

    $this->put(route('achievements.update', $achievement), achievementForm(['published_at' => now()->toDateTimeString(), 'position' => 99]))
        ->assertSessionHasNoErrors();

    expect($achievement->refresh()->only(['position', 'published_at']))->toBe($before);
});

test('an achievement needs proof visitors can see before it is published', function (Closure $proof, bool $allowed) {
    $achievement = Achievement::factory()->create($proof());

    $this->from(route('achievements.edit', $achievement))
        ->put(route('achievements.publish', $achievement))
        ->assertRedirect(route('achievements.edit', $achievement))
        ->assertInertiaFlash('toast.type', $allowed ? 'success' : 'error');

    expect($achievement->refresh()->isPublished())->toBe($allowed);
})->with([
    'nothing' => [fn () => [], false],
    'draft certificate' => [fn () => ['certificate_id' => Certificate::factory()->create()->id], false],
    'published certificate' => [fn () => ['certificate_id' => Certificate::factory()->published()->create()->id], true],
    'link' => [fn () => ['proof_url' => 'https://example.com'], true],
]);

test('a published achievement cannot be saved without its proof', function () {
    $achievement = Achievement::factory()->published()->create(['proof_url' => 'https://example.com']);

    $this->put(route('achievements.update', $achievement), achievementForm(['proof_url' => '']))
        ->assertSessionHasErrors('proof_url');

    expect($achievement->refresh()->proof_url)->toBe('https://example.com');

    $certificate = Certificate::factory()->published()->create();

    $this->put(route('achievements.update', $achievement), achievementForm(['proof_url' => '', 'certificate_id' => $certificate->id]))
        ->assertSessionHasNoErrors();

    expect($achievement->refresh()->certificate_id)->toBe($certificate->id);
});

test('achievements can be put in a new order', function () {
    [$a, $b] = Achievement::factory()->count(2)->create()->all();

    $this->put(route('achievements.reorder'), ['ids' => [$a->id, $b->id]])->assertSessionHasNoErrors();

    $this->get(route('achievements.index'))->assertInertia(fn (Assert $page) => $page
        ->component('achievements/index')
        ->where('achievements.0.id', $a->id)
        ->where('achievements.0.hasProof', false)
        ->where('achievements.1.id', $b->id));
});

test('an achievement can be withdrawn and deleted', function () {
    $achievement = Achievement::factory()->published()->create(['proof_url' => 'https://example.com']);

    $this->delete(route('achievements.unpublish', $achievement));
    expect($achievement->refresh()->isPublished())->toBeFalse();

    $this->delete(route('achievements.destroy', $achievement))->assertRedirect(route('achievements.index'));
    expect(Achievement::query()->count())->toBe(0);
});

test('unticking the pin takes an achievement off the first screen', function () {
    $achievement = Achievement::factory()->create(['is_pinned' => true]);
    $form = achievementForm();
    // A browser leaves an unticked box out of the form.
    unset($form['is_pinned']);

    $this->put(route('achievements.update', $achievement), $form)->assertSessionHasNoErrors();

    expect($achievement->refresh()->is_pinned)->toBeFalse();
});
