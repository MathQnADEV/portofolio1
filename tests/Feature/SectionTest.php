<?php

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
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function sectionForm(array $changes = []): array
{
    return array_replace([
        'title' => 'Cyber Security',
        'subtitle' => ['id' => 'Keamanan siber', 'en' => '', 'ja' => 'セキュリティ'],
        'source' => 'certificates',
        'layout' => 'cards',
        'item_limit' => 6,
        'accent' => 'salju',
    ], $changes);
}

function builtIn(string $title): Section
{
    return Section::query()->where('title', $title)->sole();
}

test('a fresh site already has the four built-in sections in order', function () {
    $sections = Section::query()->published()->inOrder()->get();

    expect($sections->pluck('title')->all())->toBe(['News', 'About', 'Awards', 'Projects'])
        ->and($sections->pluck('layout')->all())->toBe([SectionLayout::List, SectionLayout::Story, SectionLayout::Cards, SectionLayout::Posters])
        ->and($sections->pluck('source')->all())->toBe([SectionSource::News, SectionSource::About, SectionSource::Achievements, SectionSource::Projects])
        ->and($sections->every->is_built_in)->toBeTrue();
});

test('a new section starts hidden, after the ones that are already there', function (string $layout) {
    $this->post(route('sections.store'), sectionForm(['layout' => $layout]))->assertSessionHasNoErrors();

    $section = Section::query()->inOrder()->get()->last();

    expect($section->title)->toBe('Cyber Security')
        ->and($section->subtitle->toArray())->toBe(['id' => 'Keamanan siber', 'en' => '', 'ja' => 'セキュリティ'])
        ->and($section->layout->value)->toBe($layout)
        ->and($section->item_limit)->toBe(6)
        ->and($section->isPublished())->toBeFalse()
        ->and($section->is_built_in)->toBeFalse();
})->with(['list', 'story', 'cards', 'posters']);

test('a value outside the offered choices is refused', function (array $changes, string $field) {
    $this->post(route('sections.store'), sectionForm($changes))->assertSessionHasErrors($field);

    expect(Section::query()->count())->toBe(4);
})->with([
    'free layout' => [['layout' => 'grid'], 'layout'],
    'the about text, which belongs to its own section' => [['source' => 'about'], 'source'],
    'unknown source' => [['source' => 'users'], 'source'],
    'unknown colour' => [['accent' => '#ff0000'], 'accent'],
    'no items at all' => [['item_limit' => 0], 'item_limit'],
    'too many items' => [['item_limit' => 13], 'item_limit'],
    'title too long for the screen' => [['title' => str_repeat('a', 25)], 'title'],
    'no small title' => [['subtitle' => ['id' => '']], 'subtitle.id'],
]);

test('a section written by hand needs no number of items', function () {
    $this->post(route('sections.store'), sectionForm(['source' => 'custom', 'item_limit' => null]))->assertSessionHasNoErrors();

    expect(builtIn('Cyber Security')->source)->toBe(SectionSource::Custom);
});

test('a form cannot make a section built-in or show it', function () {
    $this->post(route('sections.store'), sectionForm(['is_built_in' => true, 'published_at' => now(), 'position' => -5]));

    $section = builtIn('Cyber Security');

    expect($section->is_built_in)->toBeFalse()
        ->and($section->isPublished())->toBeFalse()
        ->and($section->position)->toBe(5);
});

test('a built-in section can be changed and hidden, but keeps its source and cannot be deleted', function () {
    $awards = builtIn('Awards');

    $this->put(route('sections.update', $awards), sectionForm(['title' => 'Results', 'source' => 'projects', 'layout' => 'list']))
        ->assertSessionHasNoErrors();
    $this->delete(route('sections.unpublish', $awards));
    $this->from(route('sections.edit', $awards))->delete(route('sections.destroy', $awards))
        ->assertRedirect(route('sections.edit', $awards))
        ->assertInertiaFlash('toast.type', 'error');

    $awards->refresh();

    expect($awards->title)->toBe('Results')
        ->and($awards->layout)->toBe(SectionLayout::List)
        ->and($awards->source)->toBe(SectionSource::Achievements)
        ->and($awards->isPublished())->toBeFalse();
});

test('the about section always stays a story', function () {
    $this->put(route('sections.update', builtIn('About')), sectionForm(['title' => 'About', 'layout' => 'posters']))
        ->assertSessionHasNoErrors();

    expect(builtIn('About')->layout)->toBe(SectionLayout::Story);
});

test('the panel tells which sections have something a visitor can see', function (string $title, Closure $draft, Closure $publish) {
    $hasContent = fn (): bool => collect($this->get(route('sections.index'))->inertiaProps('sections'))
        ->firstWhere('title', $title)['hasContent'];

    $draft();
    expect($hasContent())->toBeFalse();

    $publish();
    expect($hasContent())->toBeTrue();
})->with([
    'news from a project' => ['News', fn () => Project::factory()->create(), fn () => Project::factory()->published()->create()],
    'news from an achievement' => ['News', fn () => Achievement::factory()->create(), fn () => Achievement::factory()->published()->create()],
    'news from a certificate' => ['News', fn () => Certificate::factory()->create(), fn () => Certificate::factory()->published()->create()],
    'projects' => ['Projects', fn () => Project::factory()->create(), fn () => Project::factory()->published()->create()],
    'awards' => ['Awards', fn () => Achievement::factory()->create(), fn () => Achievement::factory()->published()->create()],
    'about' => ['About', fn () => null, fn () => SiteProfile::current()->fill(['about' => ['id' => 'Cerita.']])->save()],
    'written by hand' => [
        'Sendiri',
        fn () => Section::factory()->create(['title' => 'Sendiri']),
        fn () => SectionItem::factory()->for(builtIn('Sendiri'))->create(),
    ],
]);

test('sections can be reordered and shown', function () {
    $section = Section::factory()->create(['title' => 'Game']);
    $ids = Section::query()->inOrder()->pluck('id')->all();

    $this->put(route('sections.reorder'), ['ids' => array_reverse($ids)])->assertSessionHasNoErrors();
    $this->put(route('sections.publish', $section));

    $this->get(route('sections.index'))->assertInertia(fn (Assert $page) => $page
        ->component('sections/index')
        ->has('sections', 5)
        ->where('sections.0.title', 'Game')
        ->where('sections.0.isPublished', true)
        ->where('sections.4.title', 'News'));
});

test('a figure keeps its transparent background and replaces the previous one', function () {
    $news = builtIn('News');
    $cutout = imagecreatetruecolor(60, 90);
    imagesavealpha($cutout, true);
    imagefill($cutout, 0, 0, imagecolorallocatealpha($cutout, 0, 0, 0, 127));
    ob_start();
    imagepng($cutout);
    $png = (string) ob_get_clean();

    $this->post(route('sections.image.update', $news), ['image' => realUpload('tokoh.png', $png)])->assertSessionHasNoErrors();
    $first = $news->refresh()->image_path;
    $this->post(route('sections.image.update', $news), ['image' => realUpload('tokoh.png', $png)]);
    $second = $news->refresh()->image_path;

    $stored = imagecreatefromstring(Storage::disk('public')->get($second));

    expect(imagecolorsforindex($stored, imagecolorat($stored, 5, 5))['alpha'])->toBe(127)
        ->and($first)->not->toBe($second)
        ->and(Storage::disk('public')->allFiles())->toBe([$second]);

    $this->get(route('sections.edit', $news))->assertInertia(fn (Assert $page) => $page
        ->component('sections/edit')
        ->where('section.image', ['url' => "/storage/{$second}", 'width' => 60, 'height' => 90]));

    $this->delete(route('sections.image.destroy', $news));

    expect($news->refresh()->image_path)->toBeNull()
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});

test('a figure that cannot be transparent is refused', function () {
    $this->post(route('sections.image.update', builtIn('News')), ['image' => UploadedFile::fake()->image('tokoh.jpg', 60, 90)])
        ->assertSessionHasErrors(['image' => 'File "tokoh.jpg" bukan gambar PNG atau WebP. JPG tidak bisa punya latar transparan.']);
});

test('deleting a section deletes its items and every image in it', function () {
    $section = Section::factory()->create();
    $item = SectionItem::factory()->for($section)->create();
    $this->post(route('sections.image.update', $section), ['image' => UploadedFile::fake()->image('a.png', 40, 30)]);
    $this->post(route('sections.items.image.update', [$section, $item]), ['image' => UploadedFile::fake()->image('b.jpg', 40, 30)]);
    expect(Storage::disk('public')->allFiles())->toHaveCount(2);

    $this->delete(route('sections.destroy', $section))->assertRedirect(route('sections.index'));

    expect(SectionItem::query()->count())->toBe(0)
        ->and(Section::query()->count())->toBe(4)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});
