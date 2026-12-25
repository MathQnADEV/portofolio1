<?php

namespace App\Http\Controllers;

use App\Enums\Locale;
use App\Models\SiteProfile;
use App\Services\CvFiles;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadCvController extends Controller
{
    /**
     * Mengunduh CV terbaru. Alamatnya tetap walau filenya diganti.
     */
    public function __invoke(): StreamedResponse
    {
        $disk = Storage::disk(CvFiles::Disk);
        $cv = SiteProfile::current()->cvFor(Locale::from(app()->getLocale()));

        abort_if($cv === null || ! $disk->exists($cv['path']), 404);

        return $disk->download($cv['path'], 'CV-Shaquille-Rashaun.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            // Supaya pengunjung tidak mendapat CV lama setelah filenya diganti.
            'Cache-Control' => 'no-cache',
        ]);
    }
}
