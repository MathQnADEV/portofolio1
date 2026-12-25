<?php

namespace App\Http\Controllers\General;

use App\Http\Controllers\Controller;
use App\Http\Requests\SiteProfileRequest;
use App\Models\SiteProfile;
use App\Support\TranslatedText;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(): Response
    {
        $profile = SiteProfile::current();
        $empty = TranslatedText::from([]);

        return Inertia::render('general/profile', [
            'profile' => [
                'tagline' => ($profile->tagline ?? $empty)->toArray(),
                'about' => ($profile->about ?? $empty)->toArray(),
                'email' => $profile->email,
                'linkedinUrl' => $profile->linkedin_url,
                'githubUrl' => $profile->github_url,
            ],
            'photo' => $profile->imageDetails(),
        ]);
    }

    public function update(SiteProfileRequest $request): RedirectResponse
    {
        SiteProfile::current()->fill($request->validated())->save();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Profil tersimpan.']);

        return to_route('general.profile.edit');
    }
}
