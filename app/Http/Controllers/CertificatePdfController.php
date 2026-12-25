<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\Certificates;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CertificatePdfController extends Controller
{
    /**
     * Show the original PDF to the admin. Visitors only ever get the image.
     */
    public function __invoke(Certificate $certificate): StreamedResponse
    {
        $disk = Storage::disk(Certificates::PdfDisk);

        abort_if($certificate->pdf_path === null || ! $disk->exists($certificate->pdf_path), 404);

        return $disk->response($certificate->pdf_path, Str::slug((string) $certificate->name).'.pdf', [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
