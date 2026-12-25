<?php

use App\Enums\Locale;
use App\Http\Controllers\DownloadCvController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RedirectToLocaleController;
use App\Http\Controllers\Site\ProjectController;
use App\Http\Middleware\PreventIndexing;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('/', RedirectToLocaleController::class)->name('home');

// Semua halaman publik ada di sini, supaya masing-masing punya alamat dalam tiga bahasa.
Route::prefix('{locale}')
    ->whereIn('locale', array_column(Locale::cases(), 'value'))
    ->middleware(SetLocale::class)
    ->name('site.')
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('cv', DownloadCvController::class)->name('cv');
        Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
        Route::get('projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
    });

// `auth.session` mengeluarkan perangkat lain begitu kata sandi diganti.
Route::prefix('admin')
    ->middleware(['auth', 'auth.session', PreventIndexing::class])
    ->group(base_path('routes/admin.php'));
