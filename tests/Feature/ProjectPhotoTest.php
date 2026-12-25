<?php

use App\Models\Project;
use App\Models\ProjectPhoto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');

    $this->actingAs(User::factory()->create());
    $this->project = Project::factory()->create();
});

/** Unlike Laravel's fake files, this one is recognised by its content instead of its name. */
function realUpload(string $name, string $content): UploadedFile
{
    $path = tempnam(sys_get_temp_dir(), 'foto');
    file_put_contents($path, $content);

    return new UploadedFile($path, $name, test: true);
}

/** A photo as phones store it: sideways, with the turn and the place written next to it. */
function sidewaysPhoto(int $width, int $height): UploadedFile
{
    $jpeg = UploadedFile::fake()->image('a.jpg', $width, $height)->getContent();
    $orientation = pack('vvVvv', 0x0112, 3, 1, 6, 0);
    $place = pack('vvV', 0x010E, 2, 15).pack('V', 38);
    $exif = "Exif\0\0II*\0".pack('V', 8).pack('v', 2).$place.$orientation.pack('V', 0)."RUMAH-SHAQUIL\0\0";

    return realUpload(
        'IMG_0001.jpg',
        substr($jpeg, 0, 2)."\xFF\xE1".pack('n', strlen($exif) + 2).$exif.substr($jpeg, 2),
    );
}

test('photos are shrunk and converted to webp', function () {
    $this->post(route('projects.photos.store', $this->project), ['photos' => [
        UploadedFile::fake()->image('besar.jpg', 3000, 1500),
        UploadedFile::fake()->image('kecil.png', 320, 200),
    ]])->assertSessionHasNoErrors()->assertRedirect(route('projects.edit', $this->project));

    [$large, $small] = $this->project->photos()->get()->all();

    expect([$large->width, $large->height])->toBe([1920, 960])
        ->and([$small->width, $small->height])->toBe([320, 200]);

    foreach ([$large, $small] as $photo) {
        $size = getimagesizefromstring(Storage::disk('public')->get($photo->path));

        expect($size['mime'])->toBe('image/webp')
            ->and([$size[0], $size[1]])->toBe([$photo->width, $photo->height])
            ->and($photo->path)->toEndWith('.webp');
    }
});

test('a phone photo is turned upright and forgets where it was taken', function () {
    $upload = sidewaysPhoto(400, 300);
    expect($upload->getContent())->toContain('RUMAH-SHAQUIL');

    $this->post(route('projects.photos.store', $this->project), ['photos' => [$upload]])->assertSessionHasNoErrors();

    $photo = $this->project->photos()->sole();

    expect([$photo->width, $photo->height])->toBe([300, 400])
        ->and(Storage::disk('public')->get($photo->path))->not->toContain('RUMAH-SHAQUIL')->not->toContain('EXIF');
});

test('a file that is not a usable photo is refused by name', function (Closure $upload, string $message) {
    $good = UploadedFile::fake()->image('bagus.jpg', 40, 30);

    $this->post(route('projects.photos.store', $this->project), ['photos' => [$good, $upload()]])
        ->assertSessionHasErrors(['photos.1' => $message]);

    // One bad file stops the whole upload, so nothing is half stored.
    expect(ProjectPhoto::query()->count())->toBe(0)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
})->with([
    'document' => [
        fn () => realUpload('cv.pdf', '%PDF-1.4'),
        'File "cv.pdf" bukan foto JPG, PNG, atau WebP.',
    ],
    'script named as a photo' => [
        fn () => realUpload('foto.jpg', '<?php echo 1;'),
        'File "foto.jpg" bukan foto JPG, PNG, atau WebP.',
    ],
    'vector drawing' => [
        fn () => realUpload('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script/></svg>'),
        'File "logo.svg" bukan foto JPG, PNG, atau WebP.',
    ],
    'too heavy' => [
        fn () => UploadedFile::fake()->image('berat.jpg', 40, 30)->size(15 * 1024 + 1),
        'File "berat.jpg" lebih besar dari 15 MB.',
    ],
    'too many pixels' => [
        fn () => UploadedFile::fake()->image('lebar.png', 6001, 1),
        'File "lebar.png" tidak bisa dibaca, atau sisinya lebih dari 6000 piksel.',
    ],
    'cut off halfway' => [
        fn () => realUpload('putus.png', substr(UploadedFile::fake()->image('a.png', 400, 300)->getContent(), 0, 60)),
        'Foto "putus.png" rusak atau tidak bisa dibaca.',
    ],
]);

test('an upload without photos or with too many is refused', function (array $data) {
    $this->post(route('projects.photos.store', $this->project), $data)->assertSessionHasErrors('photos');
})->with([
    'nothing' => [[]],
    'not a list' => [['photos' => 'x']],
    'eleven' => [fn () => ['photos' => array_fill(0, 11, UploadedFile::fake()->image('a.jpg', 4, 3))]],
]);

test('new photos follow the existing ones and can be reordered', function () {
    foreach (['a.jpg', 'b.jpg', 'c.jpg'] as $name) {
        $this->post(route('projects.photos.store', $this->project), ['photos' => [UploadedFile::fake()->image($name, 40, 30)]]);
    }

    [$a, $b, $c] = $this->project->photos()->pluck('id')->all();

    $this->put(route('projects.photos.reorder', $this->project), ['ids' => [$c, $a, $b]])->assertSessionHasNoErrors();

    $this->get(route('projects.edit', $this->project))->assertInertia(fn (Assert $page) => $page
        ->where('photos.0.id', $c)
        ->where('photos.0.url', '/storage/'.ProjectPhoto::query()->find($c)->path)
        ->where('photos.1.id', $a)
        ->where('photos.2.id', $b));
});

test('deleting a photo deletes its file', function () {
    $this->post(route('projects.photos.store', $this->project), ['photos' => [
        UploadedFile::fake()->image('a.jpg', 40, 30),
        UploadedFile::fake()->image('b.jpg', 40, 30),
    ]]);

    [$gone, $kept] = $this->project->photos()->get()->all();

    $this->delete(route('projects.photos.destroy', [$this->project, $gone]))->assertRedirect(route('projects.edit', $this->project));

    expect($this->project->photos()->pluck('id')->all())->toBe([$kept->id])
        ->and(Storage::disk('public')->allFiles())->toBe([$kept->path]);
});

test('photos of another project cannot be touched through this one', function () {
    $foreign = ProjectPhoto::factory()->create();

    $this->delete(route('projects.photos.destroy', [$this->project, $foreign]))->assertNotFound();
    $this->put(route('projects.photos.reorder', $this->project), ['ids' => [$foreign->id]])->assertSessionHasErrors('ids');

    expect($foreign->fresh())->not->toBeNull();
});
