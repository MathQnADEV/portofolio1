<?php

use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('local');

    $this->actingAs(User::factory()->create());
});

/**
 * @param  array<string, mixed>  $changes
 * @return array<string, mixed>
 */
function certificateForm(array $changes = []): array
{
    return array_replace([
        'name' => ['id' => 'Belajar Dasar Pemrograman Web', 'en' => '', 'ja' => ''],
        'issuer' => 'Dicoding Indonesia',
        'issued_on' => '2024-03-10',
        'expires_on' => '2027-03-10',
        'credential_id' => 'ABC123',
        'credential_url' => 'https://example.com/certificates/ABC123',
    ], $changes);
}

function pdfUpload(string $name = 'sertifikat.pdf'): UploadedFile
{
    return realUpload($name, "%PDF-1.4\n1 0 obj<</Type/Catalog>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF");
}

/** @return list<string> */
function storedFiles(): array
{
    return [...Storage::disk('public')->allFiles(), ...Storage::disk('local')->allFiles()];
}

test('a certificate is stored as a draft with its credential', function () {
    $this->post(route('certificates.store'), certificateForm())->assertSessionHasNoErrors();

    $certificate = Certificate::query()->sole();

    expect($certificate->isPublished())->toBeFalse()
        ->and((string) $certificate->name)->toBe('Belajar Dasar Pemrograman Web')
        ->and($certificate->issued_on->toDateString())->toBe('2024-03-10')
        ->and($certificate->expires_on->toDateString())->toBe('2027-03-10')
        ->and($certificate->credential_id)->toBe('ABC123')
        ->and($certificate->image_path)->toBeNull();
});

test('a pdf is kept private and visitors only get its image', function () {
    $this->post(route('certificates.store'), certificateForm([
        'document' => pdfUpload(),
        'preview' => UploadedFile::fake()->image('preview.png', 2400, 1700),
    ]))->assertSessionHasNoErrors();

    $certificate = Certificate::query()->sole();

    expect([$certificate->image_width, $certificate->image_height])->toBe([1920, 1360])
        ->and(Storage::disk('public')->allFiles())->toBe([$certificate->image_path])
        ->and($certificate->image_path)->toEndWith('.webp')
        ->and(Storage::disk('local')->allFiles())->toBe([$certificate->pdf_path]);

    $response = $this->get(route('certificates.pdf', $certificate))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    expect($response->streamedContent())->toStartWith('%PDF-1.4')
        ->and($response->headers->get('Content-Disposition'))->toContain('belajar-dasar-pemrograman-web.pdf');

    auth()->logout();

    $this->get(route('certificates.pdf', $certificate))->assertRedirect(route('login'));
});

test('an image can be used instead of a pdf', function () {
    $this->post(route('certificates.store'), certificateForm(['document' => UploadedFile::fake()->image('scan.jpg', 800, 600)]))
        ->assertSessionHasNoErrors();

    $certificate = Certificate::query()->sole();

    expect($certificate->image_path)->not->toBeNull()
        ->and($certificate->pdf_path)->toBeNull();

    $this->get(route('certificates.pdf', $certificate))->assertNotFound();
});

test('replacing a file removes the old one', function (Closure $files, bool $keepsPdf, int $expectedFiles) {
    $this->post(route('certificates.store'), certificateForm([
        'document' => pdfUpload(),
        'preview' => UploadedFile::fake()->image('lama.png', 400, 300),
    ]));

    $certificate = Certificate::query()->sole();
    [$oldImage, $oldPdf] = [$certificate->image_path, $certificate->pdf_path];

    $this->put(route('certificates.update', $certificate), certificateForm($files()))->assertSessionHasNoErrors();
    $certificate->refresh();

    expect($certificate->image_path)->not->toBe($oldImage)
        ->and($certificate->pdf_path === $oldPdf)->toBe($keepsPdf)
        ->and(storedFiles())->toHaveCount($expectedFiles)
        ->and(storedFiles())->toBe(array_values(array_filter([$certificate->image_path, $certificate->pdf_path])));
})->with([
    'a new pdf' => [fn () => ['document' => pdfUpload('baru.pdf'), 'preview' => UploadedFile::fake()->image('baru.png', 40, 30)], false, 2],
    'an image instead' => [fn () => ['document' => UploadedFile::fake()->image('baru.jpg', 40, 30)], false, 1],
    'only a better image' => [fn () => ['preview' => UploadedFile::fake()->image('baru.png', 40, 30)], true, 2],
]);

test('changing the details keeps the files', function () {
    $this->post(route('certificates.store'), certificateForm(['document' => UploadedFile::fake()->image('a.jpg', 40, 30)]));
    $certificate = Certificate::query()->sole();

    $this->put(route('certificates.update', $certificate), certificateForm(['issuer' => 'Oracle', 'expires_on' => '']))
        ->assertSessionHasNoErrors();

    expect($certificate->refresh()->issuer)->toBe('Oracle')
        ->and($certificate->expires_on)->toBeNull()
        ->and(storedFiles())->toBe([$certificate->image_path]);
});

test('unusable files are refused and nothing is stored', function (Closure $files, string $field, string $message) {
    $this->post(route('certificates.store'), certificateForm($files()))->assertSessionHasErrors([$field => $message]);

    expect(Certificate::query()->count())->toBe(0)->and(storedFiles())->toBe([]);
})->with([
    'pdf without an image' => [
        fn () => ['document' => pdfUpload()],
        'preview',
        'Gambar untuk PDF ini belum ada. Tunggu sampai gambarnya muncul, atau pilih gambarnya sendiri.',
    ],
    'web page named as a pdf' => [
        fn () => ['document' => realUpload('sertifikat.pdf', '<html><script>alert(1)</script></html>')],
        'document',
        'File "sertifikat.pdf" bukan PDF, JPG, PNG, atau WebP.',
    ],
    'pdf used as the image' => [
        fn () => ['document' => pdfUpload(), 'preview' => pdfUpload('gambar.png')],
        'preview',
        'File "gambar.png" bukan gambar JPG, PNG, atau WebP.',
    ],
    'broken image next to a good pdf' => [
        fn () => ['document' => pdfUpload(), 'preview' => realUpload('putus.png', substr(UploadedFile::fake()->image('a.png', 400, 300)->getContent(), 0, 60))],
        'preview',
        'File "putus.png" rusak atau tidak bisa dibaca.',
    ],
]);

test('incomplete or impossible details are refused', function (array $changes, string $field) {
    $this->travelTo('2026-12-25 04:00:00');

    $this->post(route('certificates.store'), certificateForm($changes))->assertSessionHasErrors($field);

    expect(Certificate::query()->count())->toBe(0);
})->with([
    'no indonesian name' => [['name' => ['en' => 'Web']], 'name.id'],
    'no issuer' => [['issuer' => ''], 'issuer'],
    'issued in the future' => [['issued_on' => '2026-12-26', 'expires_on' => ''], 'issued_on'],
    'issued in the year zero' => [['issued_on' => '0000-01-01'], 'issued_on'],
    'date that does not exist' => [['issued_on' => '2024-02-31'], 'issued_on'],
    'expires before it is issued' => [['expires_on' => '2024-03-09'], 'expires_on'],
    'link that runs a script' => [['credential_url' => 'javascript:alert(1)'], 'credential_url'],
    'file that is text' => [['document' => 'x'], 'document'],
]);

test('a certificate issued today in makassar is accepted while it is still yesterday in utc', function () {
    $this->travelTo('2026-12-24 17:00:00');

    $this->post(route('certificates.store'), certificateForm(['issued_on' => '2026-12-25']))->assertSessionHasNoErrors();
});

test('a certificate is marked once its last valid day is over', function (?string $expiresOn, string $now, bool $expired) {
    Certificate::factory()->create(['issued_on' => '2024-01-01', 'expires_on' => $expiresOn]);

    $this->travelTo($now);

    $this->get(route('certificates.index'))
        ->assertInertia(fn (Assert $page) => $page->where('certificates.0.isExpired', $expired));
})->with([
    'never expires' => [null, '2030-01-01 00:00:00', false],
    // 15:59 UTC is 23:59 in Makassar.
    'on its last day' => ['2026-12-25', '2026-12-25 15:59:00', false],
    'one minute later' => ['2026-12-25', '2026-12-25 16:00:00', true],
]);

test('the list shows the newest first with readable dates', function () {
    Certificate::factory()->create(['issued_on' => '2023-05-01', 'issuer' => 'Oracle']);
    Certificate::factory()->create(['issued_on' => '2025-12-17', 'issuer' => 'Dicoding Indonesia']);

    $this->get(route('certificates.index'))->assertInertia(fn (Assert $page) => $page
        ->component('certificates/index')
        ->where('certificates.0.issuedOn', '17 Des 2025')
        ->where('certificates.1.issuer', 'Oracle'));

    $this->get(route('certificates.create'))->assertInertia(fn (Assert $page) => $page
        ->where('issuers', ['Dicoding Indonesia', 'Oracle']));
});

test('a certificate can be published and withdrawn', function () {
    $certificate = Certificate::factory()->create();

    $this->put(route('certificates.publish', $certificate))->assertRedirect(route('certificates.edit', $certificate));
    expect(Certificate::query()->published()->count())->toBe(1);

    $this->delete(route('certificates.unpublish', $certificate));
    expect(Certificate::query()->published()->count())->toBe(0);
});

test('the only proof of a published achievement cannot disappear', function (string $method, string $route) {
    $certificate = Certificate::factory()->published()->create();
    $achievement = Achievement::factory()->published()->create(['name' => ['id' => 'LKS Nasional'], 'certificate_id' => $certificate->id]);

    $this->from(route('certificates.edit', $certificate))
        ->{$method}(route($route, $certificate))
        ->assertRedirect(route('certificates.edit', $certificate))
        ->assertInertiaFlash('toast.type', 'error');

    expect($certificate->refresh()->isPublished())->toBeTrue();

    $achievement->update(['proof_url' => 'https://example.com/pengumuman']);

    $this->{$method}(route($route, $certificate))->assertInertiaFlash('toast.type', 'success');
})->with([
    'withdrawn' => ['delete', 'certificates.unpublish'],
    'deleted' => ['delete', 'certificates.destroy'],
]);

test('deleting a certificate removes its files and leaves drafts without that proof', function () {
    $this->post(route('certificates.store'), certificateForm([
        'document' => pdfUpload(),
        'preview' => UploadedFile::fake()->image('a.png', 40, 30),
    ]));
    $certificate = Certificate::query()->sole();
    $draft = Achievement::factory()->create(['certificate_id' => $certificate->id]);

    $this->delete(route('certificates.destroy', $certificate))->assertRedirect(route('certificates.index'));

    expect(Certificate::query()->count())->toBe(0)
        ->and(storedFiles())->toBe([])
        ->and($draft->refresh()->certificate_id)->toBeNull();
});
