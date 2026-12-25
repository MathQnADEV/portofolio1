<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;

class CertificatePublicationController extends Controller
{
    public function store(Certificate $certificate): RedirectResponse
    {
        $certificate->publish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Sertifikat terbit dan terlihat oleh pengunjung.']);

        return to_route('certificates.edit', $certificate);
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $certificate->unpublish();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Sertifikat kembali menjadi Draf dan hilang dari situs.']);

        return to_route('certificates.edit', $certificate);
    }
}
