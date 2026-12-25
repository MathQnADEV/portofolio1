<?php

use App\Models\Section;
use App\Models\SectionItem;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
    $this->section = Section::factory()->create(['title' => 'Game']);
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function itemForm(array $changes = []): array
{
    return array_replace([
        'title' => ['id' => 'Genshin Impact', 'en' => '', 'ja' => '原神'],
        'text' => ['id' => 'Main sejak rilis.', 'en' => '', 'ja' => ''],
        'url' => 'https://example.com/game',
    ], $changes);
}

test('an item holds a title, a text, and a link', function () {
    $this->post(route('sections.items.store', $this->section), itemForm())->assertSessionHasNoErrors();

    $item = $this->section->items()->sole();

    expect($item->title->toArray())->toBe(['id' => 'Genshin Impact', 'en' => '', 'ja' => '原神'])
        ->and((string) $item->text)->toBe('Main sejak rilis.')
        ->and($item->url)->toBe('https://example.com/game');
});

test('only the title is required, and clearing the rest removes it', function () {
    $item = SectionItem::factory()->for($this->section)->create(['url' => 'https://example.com']);

    $this->put(route('sections.items.update', [$this->section, $item]), itemForm([
        'text' => ['id' => '', 'en' => '', 'ja' => ''],
        'url' => '',
    ]))->assertSessionHasNoErrors();

    expect($item->refresh()->text)->toBeNull()
        ->and($item->url)->toBeNull();

    $this->get(route('sections.items.edit', [$this->section, $item]))
        ->assertInertia(fn (Assert $page) => $page->component('sections/items/edit')->where('item.text', null));
});

test('an item that would break the page is refused', function (array $changes, string $field) {
    $this->post(route('sections.items.store', $this->section), itemForm($changes))->assertSessionHasErrors($field);

    expect(SectionItem::query()->count())->toBe(0);
})->with([
    'no title' => [['title' => ['id' => '']], 'title.id'],
    'translated text without the original' => [['text' => ['id' => '', 'en' => 'Since launch.']], 'text.id'],
    'phone number' => [['text' => ['id' => 'Hubungi 0812-3456-7890.']], 'text.id'],
    'link that runs a script' => [['url' => 'javascript:alert(1)'], 'url'],
]);

test('items follow each other and can be reordered within their section', function () {
    [$a, $b, $c] = SectionItem::factory()->for($this->section)->count(3)->create()->all();
    $foreign = SectionItem::factory()->create();

    $this->put(route('sections.items.reorder', $this->section), ['ids' => [$c->id, $a->id, $b->id]])->assertSessionHasNoErrors();
    $this->put(route('sections.items.reorder', $this->section), ['ids' => [$foreign->id]])->assertSessionHasErrors('ids');

    $this->get(route('sections.edit', $this->section))->assertInertia(fn (Assert $page) => $page
        ->has('items', 3)
        ->where('items.0.id', $c->id)
        ->where('items.1.id', $a->id)
        ->where('items.2.id', $b->id));
});

test('items cannot be written into a section that is filled from elsewhere', function () {
    $news = Section::query()->where('title', 'News')->sole();

    $this->get(route('sections.items.create', $news))->assertNotFound();
    $this->post(route('sections.items.store', $news), itemForm())->assertNotFound();

    expect(SectionItem::query()->count())->toBe(0);
});

test('an item of another section cannot be touched through this one', function () {
    $foreign = SectionItem::factory()->create();

    $this->get(route('sections.items.edit', [$this->section, $foreign]))->assertNotFound();
    $this->put(route('sections.items.update', [$this->section, $foreign]), itemForm())->assertNotFound();
    $this->delete(route('sections.items.destroy', [$this->section, $foreign]))->assertNotFound();

    expect($foreign->fresh())->not->toBeNull();
});

test('the image of an item can be replaced, removed, and goes with the item', function () {
    $item = SectionItem::factory()->for($this->section)->create();
    $upload = fn () => $this->post(route('sections.items.image.update', [$this->section, $item]), ['image' => UploadedFile::fake()->image('a.jpg', 40, 30)]);

    $upload()->assertSessionHasNoErrors();
    $upload();
    expect(Storage::disk('public')->allFiles())->toBe([$item->refresh()->image_path]);

    $this->delete(route('sections.items.image.destroy', [$this->section, $item]));
    expect($item->refresh()->image_path)->toBeNull()
        ->and(Storage::disk('public')->allFiles())->toBe([]);

    $upload();
    $this->delete(route('sections.items.destroy', [$this->section, $item]))->assertRedirect(route('sections.edit', $this->section));
    expect(SectionItem::query()->count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});
