<?php

use App\Models\Experience;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->travelTo('2026-12-25 04:00:00');
    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function experienceForm(array $changes = []): array
{
    return array_replace([
        'place' => 'Kaladipa',
        'role' => ['id' => 'CTO', 'en' => '', 'ja' => ''],
        'story' => ['id' => 'Memimpin tim teknis.', 'en' => '', 'ja' => ''],
        'started_on' => '2024-03',
        'ended_on' => '2025-06',
    ], $changes);
}

test('an experience is stored as a draft with its period', function () {
    $this->post(route('experiences.store'), experienceForm())->assertSessionHasNoErrors();

    $experience = Experience::query()->sole();

    expect($experience->isPublished())->toBeFalse()
        ->and($experience->started_on->toDateString())->toBe('2024-03-01')
        ->and($experience->ended_on->toDateString())->toBe('2025-06-01')
        ->and($experience->isCurrent())->toBeFalse();
});

test('an experience that is still going has no end, whatever the form says', function () {
    $this->post(route('experiences.store'), experienceForm(['is_current' => '1', 'ended_on' => 'x']))->assertSessionHasNoErrors();

    expect(Experience::query()->sole()->isCurrent())->toBeTrue();

    // Unticking it later asks for the end again.
    $this->put(route('experiences.update', Experience::query()->sole()), experienceForm(['ended_on' => '']))
        ->assertSessionHasErrors(['ended_on' => 'Isi bulan selesainya, atau centang Masih berjalan.']);
});

test('impossible periods and incomplete fields are refused', function (array $changes, string $field) {
    $this->post(route('experiences.store'), experienceForm($changes))->assertSessionHasErrors($field);

    expect(Experience::query()->count())->toBe(0);
})->with([
    'no place' => [['place' => ''], 'place'],
    'no indonesian story' => [['story' => ['en' => 'x']], 'story.id'],
    'ends before it starts' => [['ended_on' => '2024-02'], 'ended_on'],
    'starts next month' => [['started_on' => '2027-01', 'ended_on' => '2027-02'], 'started_on'],
    'ends next month' => [['ended_on' => '2027-01'], 'ended_on'],
    'month that does not exist' => [['started_on' => '2024-13'], 'started_on'],
    'full date' => [['started_on' => '2024-03-15'], 'started_on'],
]);

test('the current one comes first, then the most recently finished', function () {
    $old = Experience::factory()->create(['started_on' => '2020-01-01', 'ended_on' => '2021-01-01']);
    $current = Experience::factory()->current()->create(['started_on' => '2022-01-01']);
    $recent = Experience::factory()->create(['started_on' => '2019-01-01', 'ended_on' => '2025-12-01']);

    $this->get(route('experiences.index'))->assertInertia(fn (Assert $page) => $page
        ->component('experiences/index')
        ->where('experiences.0.id', $current->id)
        ->where('experiences.0.endedOn', null)
        ->where('experiences.1.id', $recent->id)
        ->where('experiences.1.endedOn', 'Des 2025')
        ->where('experiences.2.id', $old->id));
});

test('an experience can be published, withdrawn, and deleted', function () {
    $experience = Experience::factory()->create();

    $this->put(route('experiences.publish', $experience))->assertRedirect(route('experiences.edit', $experience));
    expect(Experience::query()->published()->count())->toBe(1);

    $this->delete(route('experiences.unpublish', $experience));
    expect(Experience::query()->published()->count())->toBe(0);

    $this->delete(route('experiences.destroy', $experience))->assertRedirect(route('experiences.index'));
    expect(Experience::query()->count())->toBe(0);
});
