<?php

use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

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

test('an empty site still opens', function () {
    $this->get('/id')->assertOk()->assertDontSee('rel="preload" as="image"', false)->assertInertia(fn (Assert $page) => $page
        ->component('site/home')
        ->where('tagline', null)
        ->where('photo', null)
        ->where('world', null)
        ->where('hasCv', false)
        ->where('contact', ['email' => null, 'linkedin' => null, 'github' => null])
        ->where('news', ['pinned' => [], 'anchor' => null])
        ->where('featured', null)
        ->where('sections', []));
});

test('the first screen speaks the language of the page', function (string $locale, string $tagline, string $subtitle) {
    SiteProfile::current()->fill(['tagline' => ['id' => 'Halo', 'ja' => 'こんにちは']])->save();
    Project::factory()->published()->create();

    $this->get("/{$locale}")->assertInertia(fn (Assert $page) => $page
        ->where('tagline', $tagline)
        ->where('sections.0.subtitle', $subtitle));
})->with([
    'indonesian' => ['id', 'Halo', 'Kabar terbaru'],
    'japanese' => ['ja', 'こんにちは', 'お知らせ'],
    'not translated yet' => ['en', 'Halo', "What's new"],
]);

test('nothing a visitor may not see is sent to the browser', function () {
    Project::factory()->create(['name' => 'RAHASIA-PROYEK', 'is_featured' => true]);
    Achievement::factory()->create(['name' => ['id' => 'RAHASIA-PRESTASI'], 'is_pinned' => true]);
    Certificate::factory()->create(['name' => ['id' => 'RAHASIA-SERTIFIKAT'], 'is_pinned' => true]);
    SectionItem::factory()->for(Section::factory()->create(['title' => 'RAHASIA-BAGIAN']))->create();
    SiteProfile::current()->forceFill(['world_original' => 'world/RAHASIA.png'])->save();

    $this->get('/id')->assertOk()->assertDontSee('RAHASIA');
});

test('the two news published last are pinned, whatever their kind', function () {
    Achievement::factory()->create(['name' => ['id' => 'Lama'], 'is_pinned' => true, 'published_at' => now()->subDays(3)]);
    Certificate::factory()->create(['name' => ['id' => 'Tengah'], 'issuer' => 'BNSP', 'is_pinned' => true, 'published_at' => now()->subDays(2)]);
    Achievement::factory()->create(['name' => ['id' => 'Baru'], 'result' => ['id' => 'Peringkat 9'], 'is_pinned' => true, 'published_at' => now()->subDay()]);

    $this->get('/id')->assertInertia(fn (Assert $page) => $page
        ->has('news.pinned', 2)
        ->where('news.pinned.0.type', 'achievement')
        ->where('news.pinned.0.title', 'Baru')
        ->where('news.pinned.0.text', 'Peringkat 9')
        ->where('news.pinned.1.type', 'certificate')
        ->where('news.pinned.1.title', 'Tengah')
        ->where('news.pinned.1.text', 'BNSP'));
});

test('the featured project at the top is shown with its cover', function () {
    Storage::fake('public');
    Project::factory()->published()->create(['name' => 'Kedua', 'is_featured' => true, 'position' => 2]);
    $first = Project::factory()->published()->create(['name' => 'Pertama', 'is_featured' => true, 'position' => 1]);
    $photo = $first->photos()->create(['path' => 'projects/a.webp', 'width' => 40, 'height' => 30, 'position' => 1]);

    $this->get('/id')->assertInertia(fn (Assert $page) => $page
        ->where('featured.name', 'Pertama')
        ->where('featured.cover', $photo->url()));
});

test('only sections with something to see are on the page, in their own order', function () {
    // Fills News and Projects, but leaves About and Awards empty.
    Project::factory()->published()->create(['is_featured' => true]);
    [$news, , , $projects] = Section::query()->inOrder()->get()->all();
    $projects->forceFill(['position' => 0])->save();

    $this->get('/id')->assertInertia(fn (Assert $page) => $page
        ->has('sections', 2)
        ->where('sections.0.anchor', "projects-{$projects->id}")
        ->where('sections.1.anchor', "news-{$news->id}")
        ->where('featured.anchor', "projects-{$projects->id}")
        ->where('news.anchor', "news-{$news->id}"));

    // A link may not lead to a section that is gone.
    $projects->unpublish();

    $this->get('/id')->assertInertia(fn (Assert $page) => $page
        ->has('sections', 1)
        ->where('featured.anchor', null));
});

test('the world starts loading before the scripts do', function () {
    SiteProfile::current()->forceFill(['world_large' => 'world/a.webp', 'world_small' => 'world/a-small.webp'])->save();

    $this->get('/id')
        ->assertSee('<link rel="preload" as="image" href="/storage/world/a.webp" media="(min-width: 769px)">', false)
        ->assertSee('<link rel="preload" as="image" href="/storage/world/a-small.webp" media="(max-width: 768px)">', false);
});

test('the photo on the first screen is managed from the panel', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());

    $this->post(route('general.photo.update'), ['image' => UploadedFile::fake()->image('foto.jpg', 60, 90)])
        ->assertSessionHasErrors('image');
    $this->post(route('general.photo.update'), ['image' => UploadedFile::fake()->image('foto.png', 60, 90)])
        ->assertSessionHasNoErrors();

    $photo = ['url' => '/storage/'.SiteProfile::current()->image_path, 'width' => 60, 'height' => 90];
    $this->get(route('general.profile.edit'))->assertInertia(fn (Assert $page) => $page->where('photo', $photo));
    $this->get('/id')->assertInertia(fn (Assert $page) => $page->where('photo', $photo));

    $this->delete(route('general.photo.destroy'));

    expect(SiteProfile::current()->image_path)->toBeNull()
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

test('the first screen only shows what was chosen for it', function () {
    Project::factory()->published()->create(['is_featured' => false]);
    Achievement::factory()->published()->create();
    Certificate::factory()->published()->create();

    $this->get('/id')->assertInertia(fn (Assert $page) => $page->where('featured', null)->where('news.pinned', []));
});

test('the closing links to the ways to reach Shaquille', function () {
    SiteProfile::current()->fill(['email' => 'halo@example.com', 'linkedin_url' => 'https://www.linkedin.com/in/x', 'github_url' => 'https://github.com/x'])->save();

    $this->get('/id')->assertInertia(fn (Assert $page) => $page->where('contact', [
        'email' => 'halo@example.com',
        'linkedin' => 'https://www.linkedin.com/in/x',
        'github' => 'https://github.com/x',
    ]));
});
