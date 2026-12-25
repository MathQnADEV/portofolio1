<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Inertia\ExceptionResponse;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->configureErrorPages();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }

    /**
     * Show our own error page. Server errors keep their details while debugging.
     */
    protected function configureErrorPages(): void
    {
        Inertia::handleExceptionsUsing(function (ExceptionResponse $error): ExceptionResponse|RedirectResponse|null {
            $request = $error->request;
            $status = $error->statusCode();

            if ($request->expectsJson() && ! $request->hasHeader('X-Inertia')) {
                return null;
            }

            if ($status === 419) {
                Inertia::flash('toast', ['type' => 'error', 'message' => 'Halaman terlalu lama terbuka. Coba lagi.']);

                return back(303);
            }

            $handled = in_array($status, [403, 404, 429], true)
                || (in_array($status, [500, 503], true) && ! config('app.debug'));

            if (! $handled) {
                return null;
            }

            // The user lookup may be what failed, so server errors skip it.
            $signedIn = $status < 500 && $request->user() !== null;

            return $error->render('error', [
                'status' => $status,
                'homeUrl' => route($signedIn ? 'dashboard' : 'home', absolute: false),
            ]);
        });
    }
}
