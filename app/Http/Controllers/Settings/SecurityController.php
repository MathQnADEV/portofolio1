<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\PasswordUpdateRequest;
use App\Http\Requests\Settings\TwoFactorAuthenticationRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Fortify\Fortify;

class SecurityController extends Controller
{
    /**
     * Show the user's security settings page.
     */
    public function edit(TwoFactorAuthenticationRequest $request): Response
    {
        // Membatalkan pemasangan verifikasi dua langkah yang ditinggal sebelum selesai.
        $request->ensureStateIsValid();

        $user = $request->user();

        return Inertia::render('settings/security', [
            'passwordRules' => Password::defaults()->toPasswordRulesString(),
            'twoFactorEnabled' => $user->hasEnabledTwoFactorAuthentication(),
            'twoFactorSetup' => $this->pendingSetup($user),
            // Hanya dikirim saat diminta, supaya kodenya tidak ikut di setiap kunjungan.
            'recoveryCodes' => Inertia::optional(fn (): array => $user->hasEnabledTwoFactorAuthentication() ? $user->recoveryCodes() : []),
        ]);
    }

    /**
     * Update the user's password.
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $request->user()->update([
            'password' => $request->validated('password'),
        ]);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Kata sandi diganti. Perangkat lain sudah dikeluarkan.']);

        return back();
    }

    /**
     * @return array{qrCode: string, secret: string}|null
     */
    private function pendingSetup(User $user): ?array
    {
        if ($user->two_factor_secret === null || $user->hasEnabledTwoFactorAuthentication()) {
            return null;
        }

        return [
            'qrCode' => 'data:image/svg+xml;base64,'.base64_encode($user->twoFactorQrCodeSvg()),
            'secret' => Fortify::currentEncrypter()->decrypt($user->two_factor_secret),
        ];
    }
}
