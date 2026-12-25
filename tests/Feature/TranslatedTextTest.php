<?php

use App\Enums\Locale;
use App\Support\TranslatedText;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TranslatedNote extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return ['body' => TranslatedText::class];
    }
}

beforeEach(function () {
    Schema::create('translated_notes', function (Blueprint $table) {
        $table->id();
        $table->json('body')->nullable();
    });
});

test('the text follows the language of the page', function () {
    $text = TranslatedText::from(['id' => 'Halo', 'en' => 'Hello', 'ja' => 'こんにちは']);

    foreach (['id' => 'Halo', 'en' => 'Hello', 'ja' => 'こんにちは'] as $locale => $expected) {
        app()->setLocale($locale);

        expect((string) $text)->toBe($expected);
    }
});

test('a missing translation shows the indonesian version', function (array $versions) {
    expect(TranslatedText::from($versions)->in(Locale::Japanese))->toBe('Halo');
})->with([
    'never written' => [['id' => 'Halo']],
    'null' => [['id' => 'Halo', 'ja' => null]],
    'only spaces' => [['id' => 'Halo', 'ja' => '  ']],
    'not a text' => [['id' => 'Halo', 'ja' => ['x']]],
]);

test('all versions survive being stored', function () {
    TranslatedNote::query()->create(['body' => ['id' => ' Halo ', 'en' => '0', 'ja' => 'こんにちは', 'fr' => 'Bonjour']]);

    expect(TranslatedNote::query()->sole()->body->toArray())
        ->toBe(['id' => 'Halo', 'en' => '0', 'ja' => 'こんにちは'])
        ->and(DB::table('translated_notes')->value('body'))->toContain('こんにちは');
});

test('the admin form receives an empty field for a missing translation', function () {
    expect(TranslatedText::from(['id' => 'Halo'])->toArray())->toBe(['id' => 'Halo', 'en' => '', 'ja' => '']);
});

test('a text without any version is stored as nothing', function (mixed $value) {
    TranslatedNote::query()->create(['body' => $value]);

    expect(DB::table('translated_notes')->value('body'))->toBeNull()
        ->and(TranslatedNote::query()->sole()->body)->toBeNull();
})->with([
    'null' => [null],
    'empty fields' => [['id' => '', 'en' => null]],
]);

test('a plain string is refused because its language is unknown', function () {
    new TranslatedNote(['body' => 'Halo']);
})->throws(InvalidArgumentException::class);
