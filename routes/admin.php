<?php

use App\Http\Controllers\AchievementController;
use App\Http\Controllers\AchievementPublicationController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\CertificatePdfController;
use App\Http\Controllers\CertificatePublicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectPhotoController;
use App\Http\Controllers\ProjectPublicationController;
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

Route::resource('certificates', CertificateController::class)->except('show')->whereNumber('certificate');
Route::get('certificates/{certificate}/pdf', CertificatePdfController::class)
    ->whereNumber('certificate')->name('certificates.pdf');
Route::put('certificates/{certificate}/publication', [CertificatePublicationController::class, 'store'])
    ->whereNumber('certificate')->name('certificates.publish');
Route::delete('certificates/{certificate}/publication', [CertificatePublicationController::class, 'destroy'])
    ->whereNumber('certificate')->name('certificates.unpublish');

Route::redirect('settings', '/admin/settings/profile');

Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('settings/security', [SecurityController::class, 'edit'])
    ->middleware('password.confirm')
    ->name('security.edit');
Route::put('settings/password', [SecurityController::class, 'update'])
    ->middleware('throttle:6,1')
    ->name('user-password.update');
