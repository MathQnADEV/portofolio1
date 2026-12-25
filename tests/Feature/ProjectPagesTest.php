<?php

use App\Enums\SectionSource;
use App\Models\Achievement;
use App\Models\Project;
use App\Models\Section;
use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

test('the list shows every published project, featured ones first', function () {
    Project::factory()->published()->create(['name' => 'Kedua', 'position' => 1]);
    Project::factory()->published()->create(['name' => 'Ketiga', 'position' => 2]);
    Project::factory()->published()->create(['name' => 'Pertama', 'position' => 3, 'is_featured' => true]);
    Project::factory()->create(['name' => 'Masih draf', 'position' => 0, 'is_featured' => true]);

    $this->get('/id/projects')->assertOk()->assertDontSee('Masih draf')->assertInertia(fn (Assert $page) => $page
        ->component('site/projects/index')
        ->where('projects', fn ($projects) => $projects->pluck('title')->all() === ['Pertama', 'Kedua', 'Ketiga'])
        ->where('projects.0.url', '/id/projects/pertama'));

    // The front page numbers its posters the same way.
    expect(array_column($this->get('/id')->inertiaProps('sections')[1]['entries'], 'title'))->toBe(['Pertama', 'Kedua', 'Ketiga']);
});

test('the list says how many projects there are and since when', function (string $locale, int $count, array $notes) {
    foreach (array_slice([2026, 2024, 2025], 0, $count) as $year) {
        Project::factory()->published()->create(['year' => $year]);
    }

    $this->get("/{$locale}/projects")->assertInertia(fn (Assert $page) => $page->where('notes', $notes));
})->with([
    'none' => ['id', 0, []],
    'one' => ['en', 1, ['1 project', '2026']],
    'several' => ['en', 3, ['3 projects', '2024–2026']],
    'japanese' => ['ja', 2, ['プロジェクト2件', '2024–2026']],
]);

test('a project page has everything there is to know', function () {
    $project = Project::factory()->published()->create([
        'name' => 'Jennae River Land', 'year' => 2026, 'poster_color' => '#c5cf8e', 'technologies' => ['Laravel', 'MySQL'],
        'site_url' => 'https://example.com', 'repo_url' => 'https://github.com/x/y',
        'role' => ['id' => 'Pembuat', 'en' => 'Maker'], 'summary' => ['id' => 'Ringkasan'], 'story' => ['id' => "Satu.\n\nDua."],
    ]);
    $project->photos()->create(['path' => 'projects/dua.webp', 'width' => 4, 'height' => 3, 'position' => 2]);
    $project->photos()->create(['path' => 'projects/satu.webp', 'width' => 40, 'height' => 30, 'position' => 1]);

    $this->get('/en/projects/jennae-river-land')->assertOk()->assertInertia(fn (Assert $page) => $page
        ->component('site/projects/show')
        ->where('project', [
            'name' => 'Jennae River Land',
            'year' => 2026,
            'role' => 'Maker',
            'summary' => 'Ringkasan',
            'story' => "Satu.\n\nDua.",
            'technologies' => ['Laravel', 'MySQL'],
            'siteUrl' => 'https://example.com',
            'repoUrl' => 'https://github.com/x/y',
            'color' => '#c5cf8e',
            'photos' => [
                ['url' => '/storage/projects/satu.webp', 'width' => 40, 'height' => 30],
                ['url' => '/storage/projects/dua.webp', 'width' => 4, 'height' => 3],
            ],
        ])
        ->where('locale.options.2.url', url('ja/projects/jennae-river-land')));
});

test('a project knows its place among the others', function () {
    foreach (['Satu', 'Dua', 'Tiga'] as $index => $name) {
        Project::factory()->published()->create(['name' => $name, 'position' => $index]);
    }

    $this->get('/id/projects/dua')->assertInertia(fn (Assert $page) => $page
        ->where('position', 1)
        ->where('projects.0.url', '/id/projects/satu')
        ->where('projects.2.url', '/id/projects/tiga'));
});

test('a draft cannot be opened, not even by the admin', function () {
    $project = Project::factory()->create(['name' => 'RAHASIA', 'site_url' => 'https://rahasia.test']);
    Project::factory()->published()->create(['name' => 'Terbit']);

    $this->get('/id/projects/rahasia')->assertNotFound()
        ->assertInertia(fn (Assert $page) => $page->component('error')->where('title', __('errors.404.title', locale: 'id')));
    $this->actingAs(User::factory()->create())->get('/id/projects/rahasia')->assertNotFound();
    $this->get('/id/projects/terbit')->assertOk()->assertDontSee('RAHASIA', false);

    $project->publish();
    $this->get('/id/projects/rahasia')->assertOk();
    $project->unpublish();
    $this->get('/id/projects/rahasia')->assertNotFound();
});

test('an address that belongs to no project is not found', function (string $address) {
    Project::factory()->published()->create(['name' => 'Ada']);

    $this->get("/id/projects/{$address}")->assertNotFound();
})->with(['tidak-ada', '1', 'ADA', 'ada%20', 'ada/lagi']);

test('the address follows the name until the project is published', function () {
    $this->actingAs(User::factory()->create());
    $project = Project::factory()->create(['name' => 'Nama Lama']);
    $rename = fn (string $name) => $this->put(route('projects.update', $project), [
        'name' => $name, 'year' => 2026, 'role' => ['id' => 'a'], 'summary' => ['id' => 'a'], 'story' => ['id' => 'a'],
        'technologies' => '', 'poster_color' => '#c5cf8e', 'is_featured' => '0', 'slug' => 'dari-formulir',
    ])->assertSessionHasNoErrors();

    $rename('X-Property & Co.');
    expect($project->refresh()->slug)->toBe('x-property-co');

    // Links that were already shared have to keep working.
    $project->publish();
    $rename('Nama Baru');
    expect($project->refresh()->only('name', 'slug'))->toBe(['name' => 'Nama Baru', 'slug' => 'x-property-co']);

    $this->get(route('projects.edit', $project))
        ->assertInertia(fn (Assert $page) => $page->where('project.siteAddress', url('id/projects/x-property-co')));
});

test('two projects never share an address', function () {
    $slugs = fn () => Project::query()->orderBy('id')->pluck('slug')->all();

    Project::factory()->count(3)->create(['name' => 'Toko Kopi']);
    expect($slugs())->toBe(['toko-kopi', 'toko-kopi-2', 'toko-kopi-3']);

    // Saving a name that did not really change keeps the address.
    Project::query()->oldest('id')->first()->update(['name' => 'Toko  kopi']);
    expect($slugs())->toBe(['toko-kopi', 'toko-kopi-2', 'toko-kopi-3']);
});

test('a name without latin letters still gets an address', function (string $name, string $slug) {
    expect(Project::factory()->create(['name' => $name])->slug)->toBe($slug);
})->with([
    'japanese' => ['図書館', 'project'],
    'only symbols' => ['***', 'project'],
    'longer once spelled out' => [str_repeat('@', 40).' '.str_repeat('a', 80), str_repeat('at-', 33).'a'],
]);

test('the menu follows the numbers on the front page', function () {
    Project::factory()->published()->create();
    Achievement::factory()->published()->create();
    $section = fn (string $title) => Section::query()->where('title', $title)->sole();
    $section('Projects')->update(['title' => 'Works']);
    $section('Works')->forceFill(['position' => 0])->save();

    $this->get('/ja/projects')->assertInertia(fn (Assert $page) => $page->where('frame.menu', [
        ['title' => 'Works', 'subtitle' => '制作実績', 'url' => '/ja/projects', 'isCurrent' => true],
        ['title' => 'News', 'subtitle' => 'お知らせ', 'url' => "/ja#news-{$section('News')->id}", 'isCurrent' => false],
        ['title' => 'Awards', 'subtitle' => '受賞・実績', 'url' => "/ja#awards-{$section('Awards')->id}", 'isCurrent' => false],
    ]));
});

test('the page stays in the menu when its section is hidden, and is listed once', function () {
    Project::factory()->published()->create();
    $builtIn = Section::query()->where('title', 'Projects')->sole();
    $second = Section::factory()->published()->create(['title' => 'Klien', 'source' => SectionSource::Projects]);
    $menu = fn (): array => array_column($this->get('/id/projects')->inertiaProps('frame.menu'), 'url', 'title');

    expect($menu())->toMatchArray(['Projects' => '/id/projects', 'Klien' => "/id#klien-{$second->id}"]);

    $second->unpublish();
    $builtIn->unpublish();
    expect($menu()['Projects'])->toBe('/id/projects');
});

test('the pages end with the same closing as the front page', function () {
    SiteProfile::current()->fill(['email' => 'halo@example.com'])->forceFill(['world_large' => 'world/a.webp', 'world_small' => 'world/a-small.webp'])->save();
    Project::factory()->published()->create(['name' => 'Ada']);
    $closing = fn (Assert $page) => $page
        ->where('contact.email', 'halo@example.com')
        ->where('world.large', '/storage/world/a.webp')
        ->etc();

    // It is far below the fold, so it may not compete with the page itself.
    $this->get('/id/projects')->assertDontSee('rel="preload" as="image"', false)
        ->assertInertia(fn (Assert $page) => $page->has('frame', $closing));
    $this->get('/id/projects/ada')->assertInertia(fn (Assert $page) => $page->has('closing', $closing));
});

test('the front page leads to the project pages', function () {
    Storage::fake('public');
    Project::factory()->published()->create(['name' => 'Ada', 'is_featured' => true]);

    $this->get('/en')->assertInertia(fn (Assert $page) => $page
        ->where('featured.url', '/en/projects/ada')
        ->where('sections.0.entries.0.url', '/en/projects/ada')
        // There is no page with all the news yet.
        ->where('sections.0.more', null)
        ->where('sections.1.more', '/en/projects'));
});
