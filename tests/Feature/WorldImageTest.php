<?php

use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('local');

    $this->actingAs(User::factory()->create());
});

/** Blue sky with a red round land in the middle. `$land` is its radius compared to half the height. */
function worldUpload(int $width, int $height, float $land): UploadedFile
{
    $image = imagecreatetruecolor($width, $height);
    imagefill($image, 0, 0, imagecolorallocate($image, 0, 0, 255));
    imagefilledellipse($image, intdiv($width, 2), intdiv($height, 2), (int) ($height * $land), (int) ($height * $land), imagecolorallocate($image, 255, 0, 0));
    ob_start();
    imagepng($image);

    return realUpload('dunia.png', (string) ob_get_clean());
}

/** The main colour at a distance from the centre, compared to half the width. */
function colourAt(GdImage $image, float $right, float $down = 0): string
{
    $centre = imagesx($image) / 2;
    $colour = imagecolorsforindex($image, imagecolorat($image, (int) ($centre + $right * $centre), (int) ($centre + $down * $centre)));

    return $colour['red'] > $colour['blue'] ? 'land' : 'sky';
}

test('the world covers the corners and its land fits the first screen', function () {
    // Wider than it is tall, so only the middle square is used.
    $this->post(route('general.world.update'), ['image' => worldUpload(1500, 1200, land: 0.56), 'horizon' => 56])
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('general.world.edit'));

    $profile = SiteProfile::current();

    foreach (['world_large' => [2800, 600], 'world_small' => [1400, 250]] as $column => [$side, $maxKilobytes]) {
        $contents = Storage::disk('public')->get($profile->{$column});
        $image = imagecreatefromstring($contents);

        expect([imagesx($image), imagesy($image)])->toBe([$side, $side])
            ->and(strlen($contents))->toBeLessThanOrEqual($maxKilobytes * 1024)
            ->and(colourAt($image, 0.39))->toBe('land')
            ->and(colourAt($image, 0.43))->toBe('sky')
            // The corner is filled with the mirrored sky, not left black.
            ->and(imagecolorsforindex($image, imagecolorat($image, 3, 3))['blue'])->toBeGreaterThan(80);
    }

    expect($profile->worldUrls()['large'])->toBe("/storage/{$profile->world_large}");

    // The size of the land can be corrected later without uploading the image again.
    $this->post(route('general.world.update'), ['horizon' => 70])->assertSessionHasNoErrors();
    $after = SiteProfile::current();

    $image = imagecreatefromstring(Storage::disk('public')->get($after->world_small));

    // Land drawn at 56% but called 70% ends up smaller: 0.41 * 56 / 70.
    expect(colourAt($image, 0.31))->toBe('land')
        ->and(colourAt($image, 0.35))->toBe('sky')
        ->and($after->world_horizon)->toBe(70)
        ->and($after->world_original)->toBe($profile->world_original)
        // The old results are gone and the original is still private.
        ->and(Storage::disk('public')->allFiles())->toEqualCanonicalizing([$after->world_large, $after->world_small])
        ->and(Storage::disk('local')->allFiles())->toBe([$after->world_original]);

    $this->get(route('general.world.original'))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
    $this->get(route('general.world.edit'))->assertInertia(fn (Assert $page) => $page
        ->component('general/world')
        ->where('world.horizon', 70)
        ->where('world.resultUrl', "/storage/{$after->world_small}"));

    auth()->logout();
    $this->get(route('general.world.original'))->assertRedirect(route('login'));
});

test('an unusable image or size is refused and changes nothing', function (Closure $data, string $field) {
    $this->post(route('general.world.update'), $data())->assertSessionHasErrors($field);

    expect(SiteProfile::query()->count())->toBe(0)
        ->and([...Storage::disk('public')->allFiles(), ...Storage::disk('local')->allFiles()])->toBe([]);
})->with([
    'no image the first time' => [fn () => ['horizon' => 56], 'image'],
    'too small' => [fn () => ['image' => UploadedFile::fake()->image('kecil.png', 1199, 1200), 'horizon' => 56], 'image'],
    'not an image' => [fn () => ['image' => pdfUpload(), 'horizon' => 56], 'image'],
    'land that is too small' => [fn () => ['image' => UploadedFile::fake()->image('a.png', 1200, 1200), 'horizon' => 39], 'horizon'],
]);
