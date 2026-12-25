<?php

use App\Http\Middleware\PreventIndexing;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'beranda')->name('home');

// `auth.session` mengeluarkan perangkat lain begitu kata sandi diganti.
Route::prefix('admin')
    ->middleware(['auth', 'auth.session', PreventIndexing::class])
    ->group(base_path('routes/admin.php'));
