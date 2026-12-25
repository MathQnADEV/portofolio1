<?php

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

Route::redirect('settings', '/admin/settings/profile');

Route::get('settings/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('settings/profile', [ProfileController::class, 'update'])->name('profile.update');

Route::get('settings/security', [SecurityController::class, 'edit'])
    ->middleware('password.confirm')
    ->name('security.edit');
Route::put('settings/password', [SecurityController::class, 'update'])
    ->middleware('throttle:6,1')
    ->name('user-password.update');
