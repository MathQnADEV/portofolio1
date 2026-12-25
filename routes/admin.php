<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AchievementImageController;
use App\Http\Controllers\AchievementPublicationController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificatePdfController;
use App\Http\Controllers\CertificatePublicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ExperiencePublicationController;
use App\Http\Controllers\General\CvController;
use App\Http\Controllers\General\FavoriteAnimeController;
use App\Http\Controllers\General\FavoriteAnimePublicationController;
use App\Http\Controllers\General\PhotoController;
use App\Http\Controllers\General\ProfileController as SiteProfileController;
use App\Http\Controllers\General\WorldController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectPhotoController;
use App\Http\Controllers\ProjectPublicationController;
use App\Http\Controllers\Sections\SectionController;
use App\Http\Controllers\Sections\SectionImageController;
use App\Http\Controllers\Sections\SectionItemController;
use App\Http\Controllers\Sections\SectionItemImageController;
use App\Http\Controllers\Sections\SectionPublicationController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', DashboardController::class)->name('dashboard');

Route::put('projects/order', [ProjectController::class, 'reorder'])->name('projects.reorder');
Route::resource('projects', ProjectController::class)->except('show')->whereNumber('project');

Route::prefix('projects/{project}')
    ->name('projects.')
    ->whereNumber(['project', 'photo'])
    ->scopeBindings()
    ->group(function () {
        Route::put('publication', [ProjectPublicationController::class, 'store'])->name('publish');
        Route::delete('publication', [ProjectPublicationController::class, 'destroy'])->name('unpublish');

        Route::post('photos', [ProjectPhotoController::class, 'store'])->name('photos.store');
        Route::put('photos/order', [ProjectPhotoController::class, 'reorder'])->name('photos.reorder');
        Route::delete('photos/{photo}', [ProjectPhotoController::class, 'destroy'])->name('photos.destroy');
    });

Route::put('achievements/order', [AchievementController::class, 'reorder'])->name('achievements.reorder');
Route::resource('achievements', AchievementController::class)->except('show')->whereNumber('achievement');
Route::put('achievements/{achievement}/publication', [AchievementPublicationController::class, 'store'])
    ->whereNumber('achievement')->name('achievements.publish');
Route::delete('achievements/{achievement}/publication', [AchievementPublicationController::class, 'destroy'])
    ->whereNumber('achievement')->name('achievements.unpublish');

Route::post('achievements/{achievement}/image', [AchievementImageController::class, 'update'])
    ->whereNumber('achievement')->name('achievements.image.update');
Route::delete('achievements/{achievement}/image', [AchievementImageController::class, 'destroy'])
    ->whereNumber('achievement')->name('achievements.image.destroy');

Route::resource('certificates', CertificateController::class)->except('show')->whereNumber('certificate');
Route::get('certificates/{certificate}/pdf', CertificatePdfController::class)
    ->whereNumber('certificate')->name('certificates.pdf');
Route::put('certificates/{certificate}/publication', [CertificatePublicationController::class, 'store'])
    ->whereNumber('certificate')->name('certificates.publish');
Route::delete('certificates/{certificate}/publication', [CertificatePublicationController::class, 'destroy'])
    ->whereNumber('certificate')->name('certificates.unpublish');

Route::resource('experiences', ExperienceController::class)->except('show')->whereNumber('experience');
Route::put('experiences/{experience}/publication', [ExperiencePublicationController::class, 'store'])
    ->whereNumber('experience')->name('experiences.publish');
Route::delete('experiences/{experience}/publication', [ExperiencePublicationController::class, 'destroy'])
    ->whereNumber('experience')->name('experiences.unpublish');

Route::put('sections/order', [SectionController::class, 'reorder'])->name('sections.reorder');
Route::resource('sections', SectionController::class)->except('show')->whereNumber('section');

Route::prefix('sections/{section}')
    ->name('sections.')
    ->whereNumber(['section', 'item'])
    ->scopeBindings()
    ->group(function () {
        Route::put('publication', [SectionPublicationController::class, 'store'])->name('publish');
        Route::delete('publication', [SectionPublicationController::class, 'destroy'])->name('unpublish');

        Route::post('image', [SectionImageController::class, 'update'])->name('image.update');
        Route::delete('image', [SectionImageController::class, 'destroy'])->name('image.destroy');

        Route::put('items/order', [SectionItemController::class, 'reorder'])->name('items.reorder');
        Route::resource('items', SectionItemController::class)->except(['index', 'show']);
        Route::post('items/{item}/image', [SectionItemImageController::class, 'update'])->name('items.image.update');
        Route::delete('items/{item}/image', [SectionItemImageController::class, 'destroy'])->name('items.image.destroy');
    });

Route::redirect('general', '/admin/general/profile');
Route::prefix('general')->name('general.')->group(function () {
    Route::get('profile', [SiteProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [SiteProfileController::class, 'update'])->name('profile.update');

    Route::post('photo', [PhotoController::class, 'update'])->name('photo.update');
    Route::delete('photo', [PhotoController::class, 'destroy'])->name('photo.destroy');

    // Bukan `{locale}`, supaya tidak tercampur dengan bahasa halaman publik.
    Route::get('cv', [CvController::class, 'edit'])->name('cv.edit');
    Route::post('cv/{cvLocale}', [CvController::class, 'update'])->name('cv.update');
    Route::delete('cv/{cvLocale}', [CvController::class, 'destroy'])->name('cv.destroy');

    Route::get('world', [WorldController::class, 'edit'])->name('world.edit');
    Route::post('world', [WorldController::class, 'update'])->name('world.update');
    Route::get('world/original', [WorldController::class, 'original'])->name('world.original');

    Route::put('animes/order', [FavoriteAnimeController::class, 'reorder'])->name('animes.reorder');
    Route::resource('animes', FavoriteAnimeController::class)->except('show')->whereNumber('anime');
    Route::put('animes/{anime}/publication', [FavoriteAnimePublicationController::class, 'store'])
        ->whereNumber('anime')->name('animes.publish');
    Route::delete('animes/{anime}/publication', [FavoriteAnimePublicationController::class, 'destroy'])
        ->whereNumber('anime')->name('animes.unpublish');
});

Route::redirect('settings', '/admin/settings/profile');

Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('settings/security', [SecurityController::class, 'edit'])
    ->middleware('password.confirm')
    ->name('security.edit');
Route::put('settings/password', [SecurityController::class, 'update'])
    ->middleware('throttle:6,1')
    ->name('user-password.update');
