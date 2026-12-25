<?php

namespace App\Http\Controllers\General;

use App\Enums\Locale;
use App\Http\Controllers\Controller;
use App\Http\Requests\CvRequest;
use App\Models\SiteProfile;
use App\Services\CvFiles;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;
use Inertia\Inertia;
use Inertia\Response;

class CvController extends Controller
{
    public function edit(): Response
    {
        $cvs = SiteProfile::current()->cvs ?? [];

        return Inertia::render('general/cv', [
            'cvs' => array_map(function (Locale $locale) use ($cvs): array {
                $file = $cvs[$locale->value] ?? null;

                return [
                    'code' => $locale->value,
                    'url' => route('site.cv', ['locale' => $locale->value]),
                    'file' => $file === null ? null : [
                        'size' => Number::fileSize($file['size']),
                        'uploadedAt' => Carbon::parse($file['uploaded_at'])
                            ->timezone(config('app.display_timezone'))
                            ->translatedFormat('d M Y, H:i').' WITA',
                    ],
                ];
            }, Locale::cases()),
        ]);
    }

    public function update(CvRequest $request, Locale $cvLocale, CvFiles $files): RedirectResponse
    {
        $files->replace(SiteProfile::current(), $cvLocale, $request->cv());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'CV diganti. Tautan unduhnya tetap sama.']);

        return to_route('general.cv.edit');
    }

    public function destroy(Locale $cvLocale, CvFiles $files): RedirectResponse
    {
        $files->remove(SiteProfile::current(), $cvLocale);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'CV dihapus.']);

        return to_route('general.cv.edit');
    }
}
