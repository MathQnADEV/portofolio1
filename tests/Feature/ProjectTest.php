<?php

use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function projectForm(array $changes = []): array
{
    return array_replace([
        'name' => 'EksporIn',
        'year' => '2025',
        'role' => ['id' => 'Pengembang Full-Stack', 'en' => '', 'ja' => ''],
        'summary' => ['id' => 'Alat bantu ekspor untuk UMKM.', 'en' => 'Export tools for small businesses.', 'ja' => ''],
        'story' => ['id' => "Alinea satu.\n\nAlinea dua.", 'en' => '', 'ja' => ''],
        'technologies' => 'Laravel, React,  laravel , ,MySQL',
        'site_url' => 'https://example.com',
        'repo_url' => '',
        'poster_color' => '#3c566e',
        'is_featured' => '1',
    ], $changes);
}

test('a new project is stored as a draft and continues to its photos', function () {
    $this->post(route('projects.store'), projectForm())
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('projects.edit', Project::query()->sole()));

    $project = Project::query()->sole();

    expect($project->isPublished())->toBeFalse()
        ->and($project->name)->toBe('EksporIn')
        ->and($project->technologies)->toBe(['Laravel', 'React', 'MySQL'])
        ->and($project->summary->toArray())->toBe(['id' => 'Alat bantu ekspor untuk UMKM.', 'en' => 'Export tools for small businesses.', 'ja' => ''])
        ->and((string) $project->story)->toBe("Alinea satu.\n\nAlinea dua.")
        ->and($project->repo_url)->toBeNull()
        ->and($project->is_featured)->toBeTrue();
});

test('a new project appears above the existing ones', function () {
    $older = Project::factory()->create();
    $newer = Project::factory()->create();

    $this->get(route('projects.index'))->assertInertia(fn (Assert $page) => $page
        ->component('projects/index')
        ->where('projects.0.id', $newer->id)
        ->where('projects.1.id', $older->id));
});

test('status and order cannot be changed through the content form', function () {
    $this->post(route('projects.store'), projectForm(['published_at' => now()->toDateTimeString(), 'position' => 99, 'id' => 77]));

    $project = Project::query()->sole();
    $before = $project->only(['id', 'position', 'published_at']);

    $this->put(route('projects.update', $project), projectForm(['published_at' => now()->toDateTimeString(), 'position' => 99, 'id' => 77]))
        ->assertSessionHasNoErrors();

    expect($before['published_at'])->toBeNull()
        ->and($before['id'])->not->toBe(77)
        ->and($project->refresh()->only(['id', 'position', 'published_at']))->toBe($before);
});

test('incomplete or broken fields are refused with a message', function (array $changes, string $field) {
    $this->post(route('projects.store'), projectForm($changes))->assertSessionHasErrors($field);

    expect(Project::query()->count())->toBe(0);
})->with([
    'no name' => [['name' => ''], 'name'],
    'no indonesian summary' => [['summary' => ['id' => '', 'en' => 'Only English']], 'summary.id'],
    'no indonesian story' => [['story' => ['en' => 'Only English']], 'story.id'],
    'text instead of languages' => [['role' => 'Pengembang'], 'role'],
    'unknown language' => [['role' => ['id' => 'Pengembang', 'fr' => 'Développeur']], 'role'],
    'list inside a language' => [['role' => ['id' => ['x']]], 'role.id'],
    'year too early' => [['year' => '1999'], 'year'],
    'year is a word' => [['year' => 'kemarin'], 'year'],
    'link that runs a script' => [['site_url' => 'javascript:alert(1)'], 'site_url'],
    'colour that escapes its place' => [['poster_color' => 'red;}'], 'poster_color'],
    'technology that is a list' => [['technologies' => [['x']]], 'technologies.0'],
]);

test('messages name the field in indonesian', function () {
    $this->post(route('projects.store'), projectForm(['summary' => ['id' => '']]))
        ->assertSessionHasErrors(['summary.id' => 'Ringkasan wajib diisi.']);
});

test('a project can be changed and optional parts can be emptied', function () {
    $project = Project::factory()->published()->create();

    $this->put(route('projects.update', $project), projectForm(['site_url' => '', 'technologies' => '', 'is_featured' => '0']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('projects.edit', $project));

    $project->refresh();

    expect($project->name)->toBe('EksporIn')
        ->and($project->site_url)->toBeNull()
        ->and($project->technologies)->toBe([])
        ->and($project->is_featured)->toBeFalse()
        ->and($project->isPublished())->toBeTrue();
});

test('the form receives every language as it is stored', function () {
    $project = Project::factory()->create(['role' => ['id' => 'Pengembang', 'ja' => '開発者']]);

    $this->get(route('projects.edit', $project))->assertInertia(fn (Assert $page) => $page
        ->component('projects/edit')
        ->where('project.role', ['id' => 'Pengembang', 'en' => '', 'ja' => '開発者'])
        ->has('photos', 0));
});

test('only published projects are offered to public pages', function () {
    $draft = Project::factory()->create();
    $published = Project::factory()->published()->create();

    expect(Project::query()->published()->pluck('id')->all())->toBe([$published->id]);

    $this->put(route('projects.publish', $draft))->assertRedirect(route('projects.edit', $draft));
    $this->delete(route('projects.unpublish', $published));

    expect(Project::query()->published()->pluck('id')->all())->toBe([$draft->id]);
});

test('publishing again keeps the original publication time', function () {
    $project = Project::factory()->create();

    $this->travelTo('2026-12-01 10:00:00', fn () => $this->put(route('projects.publish', $project)));
    $this->travelTo('2026-12-20 10:00:00', fn () => $this->put(route('projects.publish', $project)));

    expect($project->refresh()->published_at->toDateString())->toBe('2026-12-01');
});

test('projects can be put in a new order', function () {
    [$a, $b, $c] = Project::factory()->count(3)->create()->all();

    $this->put(route('projects.reorder'), ['ids' => [$b->id, $c->id, $a->id]])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('projects.index'));

    expect(Project::query()->inOrder()->pluck('id')->all())->toBe([$b->id, $c->id, $a->id]);
});

test('an outdated or tampered order is refused', function (Closure $ids) {
    $projects = Project::factory()->count(3)->create();
    $before = Project::query()->inOrder()->pluck('id')->all();

    $this->put(route('projects.reorder'), ['ids' => $ids($projects->modelKeys())])->assertSessionHasErrors();

    expect(Project::query()->inOrder()->pluck('id')->all())->toBe($before);
})->with([
    'one is missing' => [fn (array $ids) => array_slice($ids, 1)],
    'one does not exist' => [fn (array $ids) => [...$ids, 999]],
    'one is repeated' => [fn (array $ids) => [$ids[0], $ids[0], $ids[1]]],
    'not a list' => [fn (array $ids) => 'x'],
    'empty' => [fn (array $ids) => []],
]);

test('deleting a project removes its photos and nothing else', function () {
    Storage::fake('public');
    [$gone, $kept] = Project::factory()->count(2)->create()->all();

    foreach ([$gone, $kept] as $project) {
        $this->post(route('projects.photos.store', $project), ['photos' => [UploadedFile::fake()->image('a.jpg', 40, 30)]]);
    }

    $this->delete(route('projects.destroy', $gone))->assertRedirect(route('projects.index'));

    expect(Project::query()->pluck('id')->all())->toBe([$kept->id])
        ->and(ProjectPhoto::query()->pluck('project_id')->all())->toBe([$kept->id])
        ->and(Storage::disk('public')->allFiles())->toBe([$kept->photos()->sole()->path]);
});

test('an address that makes no sense is not found', function (string $address) {
    Project::factory()->create();

    $this->get("/admin/projects/{$address}/edit")->assertNotFound();
})->with(['0', '999', '1abc', '-1', '99999999999999999999']);
