<?php

use App\Models\SiteProfile;
use App\Models\User;
use App\Services\CvFiles;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('local');
});

function uploadCv(string $locale, string $marker): void
{
    test()->actingAs(User::factory()->create())
        ->post(route('general.cv.update', $locale), ['cv' => realUpload('cv.pdf', "%PDF-1.4\n%{$marker}\n%%EOF")])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('general.cv.edit'));

    auth()->logout();
}

test('the download address stays the same when the file is replaced', function () {
    uploadCv('en', 'LAMA');
    uploadCv('en', 'BARU');

    $response = $this->get('/en/cv')
        ->assertOk()
        ->assertDownload('CV-Shaquille-Rashaun.pdf')
        ->assertHeader('Content-Type', 'application/pdf');

    expect($response->streamedContent())->toContain('BARU')
        ->and($response->headers->get('Cache-Control'))->toContain('no-cache')
        ->and(Storage::disk(CvFiles::Disk)->allFiles())->toHaveCount(1);
});

test('a visitor gets the closest available language', function (array $uploaded, string $visited, string $expected) {
    foreach ($uploaded as $locale) {
        uploadCv($locale, "CV-{$locale}");
    }

    expect($this->get("/{$visited}/cv")->assertOk()->streamedContent())->toContain("CV-{$expected}");
})->with([
    'their own' => [['id', 'en'], 'id', 'id'],
    'english when theirs is missing' => [['id', 'en'], 'ja', 'en'],
    'indonesian when english is missing too' => [['id'], 'en', 'id'],
    'whatever exists' => [['ja'], 'id', 'ja'],
]);

test('there is nothing to download before a cv is uploaded', function () {
    $this->get('/id/cv')->assertNotFound();
});

test('only a pdf is accepted', function (Closure $file) {
    $this->actingAs(User::factory()->create())
        ->post(route('general.cv.update', 'id'), ['cv' => $file()])
        ->assertSessionHasErrors('cv');

    expect(Storage::disk(CvFiles::Disk)->allFiles())->toBe([]);
})->with([
    'nothing' => [fn () => null],
    'word document' => [fn () => realUpload('cv.docx', "PK\x03\x04")],
    'web page named as a pdf' => [fn () => realUpload('cv.pdf', '<html></html>')],
    'too heavy' => [fn () => UploadedFile::fake()->create('cv.pdf', 15 * 1024 + 1, 'application/pdf')],
]);

test('a language we do not offer cannot be written', function () {
    $this->actingAs(User::factory()->create())
        ->post('/admin/general/cv/fr', ['cv' => pdfUpload()])
        ->assertNotFound();
});

test('the panel shows each language and a cv can be removed', function () {
    uploadCv('id', 'A');
    $this->actingAs(User::factory()->create());

    $this->get(route('general.cv.edit'))->assertInertia(fn (Assert $page) => $page
        ->component('general/cv')
        ->where('cvs.0.code', 'id')
        ->where('cvs.0.url', url('id/cv'))
        ->has('cvs.0.file.size')
        ->where('cvs.1.file', null));

    $this->delete(route('general.cv.destroy', 'id'))->assertRedirect(route('general.cv.edit'));

    expect(SiteProfile::current()->cvs)->toBe([])
        ->and(Storage::disk(CvFiles::Disk)->allFiles())->toBe([]);
});
