<?php

use App\Enums\Accent;
use App\Enums\SectionLayout;
use App\Enums\SectionSource;
use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * @return array<string, mixed>|null
 */
function shownSection(string $title, string $locale = 'id'): ?array
{
    return collect(test()->get("/{$locale}")->inertiaProps('sections'))->firstWhere('title', $title);
}

test('news mixes the newest of every kind and leaves drafts out', function () {
    Section::query()->where('title', 'News')->update(['item_limit' => 3]);
    Project::factory()->create(['name' => 'Proyek', 'published_at' => now()->subDays(1)]);
    Achievement::factory()->create(['name' => ['id' => 'Prestasi'], 'published_at' => now()->subDays(2)]);
    Certificate::factory()->create(['name' => ['id' => 'Sertifikat'], 'published_at' => now()->subDays(3)]);
    Project::factory()->create(['name' => 'Terlalu lama', 'published_at' => now()->subDays(4)]);
    Project::factory()->create(['name' => 'Masih draf']);

    $entries = shownSection('News')['entries'];

    expect(array_column($entries, 'title'))->toBe(['Proyek', 'Prestasi', 'Sertifikat'])
        ->and(array_column($entries, 'type'))->toBe(['project', 'achievement', 'certificate']);
});

test('news carries the date it was published in Makassar', function () {
    // Already the 26th in Makassar, still the 25th in UTC.
    Project::factory()->create(['published_at' => '2026-12-25 17:30:00']);

    expect(shownSection('News')['entries'][0]['date'])->toBe('2026-12-26');
});

test('a list follows the order from the panel and stops at the chosen number', function () {
    Section::query()->where('title', 'Projects')->update(['item_limit' => 2]);

    foreach (['Ketiga' => 3, 'Pertama' => 1, 'Kedua' => 2] as $name => $position) {
        Project::factory()->published()->create(['name' => $name, 'position' => $position]);
    }

    expect(array_column(shownSection('Projects')['entries'], 'title'))->toBe(['Pertama', 'Kedua']);
});

test('a project shows its cover, its colour, and the site before the repository', function () {
    Storage::fake('public');
    $project = Project::factory()->published()->create([
        'poster_color' => '#c5cf8e', 'site_url' => 'https://example.com', 'repo_url' => 'https://github.com/x/y',
        'role' => ['id' => 'Pembuat', 'en' => 'Maker'], 'summary' => ['id' => 'Ringkasan'],
    ]);
    $project->photos()->create(['path' => 'projects/dua.webp', 'width' => 4, 'height' => 3, 'position' => 2]);
    $project->photos()->create(['path' => 'projects/satu.webp', 'width' => 40, 'height' => 30, 'position' => 1]);

    expect(shownSection('Projects', 'en')['entries'][0])->toMatchArray([
        'text' => 'Maker',
        'detail' => 'Ringkasan',
        'image' => ['url' => '/storage/projects/satu.webp', 'width' => 40, 'height' => 30],
        'color' => '#c5cf8e',
        'url' => 'https://example.com',
    ]);

    $project->update(['site_url' => null]);
    expect(shownSection('Projects')['entries'][0]['url'])->toBe('https://github.com/x/y');
});

test('an achievement uses its own image, then the one of its published certificate', function () {
    $certificate = Certificate::factory()->create();
    $certificate->forceFill(['image_path' => 'certificates/a.webp', 'image_width' => 4, 'image_height' => 3])->save();
    $achievement = Achievement::factory()->published()->create(['certificate_id' => $certificate->id, 'proof_url' => 'https://example.com']);
    $image = fn (): ?array => shownSection('Awards')['entries'][0]['image'];

    // The certificate is still a draft, so its image may not leak through the achievement.
    expect($image())->toBeNull();

    $certificate->publish();
    expect($image()['url'])->toBe('/storage/certificates/a.webp');

    $achievement->forceFill(['image_path' => 'achievements/b.webp'])->save();
    expect($image()['url'])->toBe('/storage/achievements/b.webp');
});

test('a section written by hand and the about text reach the page', function () {
    $section = Section::factory()->published()->create(['title' => 'Game', 'layout' => SectionLayout::Cards, 'accent' => Accent::Leaf]);
    SectionItem::factory()->for($section)->create(['title' => ['id' => 'Genshin'], 'text' => ['id' => 'Teks'], 'url' => 'https://example.com']);
    SiteProfile::current()->fill(['about' => ['id' => "Satu.\n\nDua.", 'ja' => '自己紹介']])->save();

    expect(shownSection('Game'))->toMatchArray(['layout' => 'cards', 'accent' => 'daun'])
        ->and(shownSection('Game')['entries'][0])->toMatchArray(['type' => 'item', 'title' => 'Genshin', 'detail' => 'Teks', 'url' => 'https://example.com', 'date' => null])
        ->and(shownSection('About', 'ja')['entries'])->toHaveCount(1)
        ->and(shownSection('About', 'ja')['entries'][0])->toMatchArray(['title' => null, 'detail' => '自己紹介']);
});

test('every source can be shown in every layout', function (SectionSource $source, SectionLayout $layout) {
    Project::factory()->published()->create();
    Achievement::factory()->published()->create();
    Certificate::factory()->published()->create();
    $section = Section::factory()->published()->create(['title' => 'Baru', 'source' => $source, 'layout' => $layout, 'item_limit' => 4]);
    SectionItem::factory()->for($section)->create();

    $shown = shownSection('Baru');

    expect($shown['layout'])->toBe($layout->value)
        ->and($shown['entries'])->not->toBeEmpty()
        ->and(array_keys($shown['entries'][0]))->toBe(['key', 'type', 'date', 'title', 'text', 'detail', 'image', 'color', 'url']);
})->with([SectionSource::News, SectionSource::Projects, SectionSource::Achievements, SectionSource::Certificates, SectionSource::Custom])
    ->with(SectionLayout::cases());

test('a draft never makes it into a section, whatever its source', function (SectionSource $source) {
    Section::factory()->published()->create(['title' => 'Baru', 'source' => $source]);
    Project::factory()->create();
    Achievement::factory()->create();
    Certificate::factory()->create();

    // With only drafts there is nothing to see, so the whole section is skipped.
    expect(shownSection('Baru'))->toBeNull();
})->with([SectionSource::News, SectionSource::Projects, SectionSource::Achievements, SectionSource::Certificates]);

test('the image of an achievement is managed from the panel and goes with it', function () {
    Storage::fake('public');
    $this->actingAs(User::factory()->create());
    $achievement = Achievement::factory()->create();
    $upload = fn () => $this->post(route('achievements.image.update', $achievement), ['image' => UploadedFile::fake()->image('lomba.jpg', 40, 30)]);

    $upload()->assertSessionHasNoErrors();
    $upload();
    expect(Storage::disk('public')->allFiles())->toBe([$achievement->refresh()->image_path])
        ->and($this->get(route('achievements.edit', $achievement))->inertiaProps('image')['width'])->toBe(40);

    $this->delete(route('achievements.image.destroy', $achievement));
    expect(Storage::disk('public')->allFiles())->toBe([]);

    $upload();
    $this->delete(route('achievements.destroy', $achievement));
    expect(Storage::disk('public')->allFiles())->toBe([]);
});

test('every accent is readable as text and as a background', function (Accent $accent) {
    $css = File::get(resource_path('css/app.css'));
    preg_match("/\\[data-aksen='{$accent->value}'\\]\\s*\\{\\s*--aksen:\\s*(#[0-9a-f]{6});\\s*--aksen-muda:\\s*(#[0-9a-f]{6});/", $css, $colours);
    [, $dark, $light] = $colours;

    $luminance = function (string $hex): float {
        $channels = array_map(function (string $pair): float {
            $value = hexdec($pair) / 255;

            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, str_split(substr($hex, 1), 2));

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    };
    $contrast = function (string $a, string $b) use ($luminance): float {
        $values = [$luminance($a), $luminance($b)];

        return (max($values) + 0.05) / (min($values) + 0.05);
    };

    // Text on cream, white text on the accent, and dark text on its light partner.
    expect($contrast($dark, '#fafaeb'))->toBeGreaterThanOrEqual(4.5)
        ->and($contrast('#ffffff', $dark))->toBeGreaterThanOrEqual(4.5)
        ->and($contrast('#222222', $light))->toBeGreaterThanOrEqual(4.5);
})->with(Accent::cases());
