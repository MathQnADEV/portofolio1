<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureViews();
        $this->configureRateLimiting();
    }

    /**
     * Configure Fortify views.
     */
    private function configureViews(): void
    {
        Fortify::loginView(fn () => Inertia::render('auth/login'));
        Fortify::twoFactorChallengeView(fn () => Inertia::render('auth/two-factor-challenge'));
        Fortify::confirmPasswordView(fn () => Inertia::render('auth/confirm-password'));
    }

    /**
     * Configure rate limiting.
     */
    private function configureRateLimiting(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $email = Str::transliterate(Str::lower($request->string(Fortify::username())->value()));

            return [
                Limit::perMinute(5)
                    ->by($email.'|'.$request->ip())
                    ->response($this->tooManyAttempts(Fortify::username())),
                // Menahan satu alamat yang mencoba banyak email sekaligus.
                Limit::perMinute(20)
                    ->by('ip|'.$request->ip())
                    ->response($this->tooManyAttempts(Fortify::username())),
            ];
        });

        RateLimiter::for('two-factor', fn (Request $request) => Limit::perMinute(5)
            ->by($request->session()->get('login.id').'|'.$request->ip())
            ->response($this->tooManyAttempts('code')));
    }

    /**
     * Pesan tunggu ditampilkan di formulirnya, bukan sebagai halaman galat 429.
     *
     * @return callable(Request, array<string, int|string>): RedirectResponse
     */
    private function tooManyAttempts(string $field): callable
    {
        return fn (Request $request, array $headers): RedirectResponse => back()->withErrors([
            $field => __('auth.throttle', ['seconds' => $headers['Retry-After'] ?? 60]),
        ]);
    }
}
