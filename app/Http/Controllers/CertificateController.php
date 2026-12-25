<?php

namespace App\Http\Controllers;

use App\Http\Requests\CertificateRequest;
use App\Models\Certificate;
use App\Services\Certificates;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class CertificateController extends Controller
{
    public function __construct(private readonly Certificates $certificates) {}

    /**
     * Show every certificate. Searching and filtering happen in the browser.
     */
    public function index(): Response
    {
        return Inertia::render('certificates/index', [
            'certificates' => Certificate::query()
                ->newestFirst()
                ->get()
                ->map(fn (Certificate $certificate): array => [
                    'id' => $certificate->id,
                    'name' => (string) $certificate->name,
                    'issuer' => $certificate->issuer,
                    'credentialId' => $certificate->credential_id,
                    'issuedOn' => $certificate->issued_on->translatedFormat('d M Y'),
                    'expiresOn' => $certificate->expires_on?->translatedFormat('d M Y'),
                    'isExpired' => $certificate->isExpired(),
                    'isPublished' => $certificate->isPublished(),
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('certificates/create', ['issuers' => $this->issuers()]);
    }

    public function store(CertificateRequest $request): RedirectResponse
    {
        $certificate = new Certificate;
        $this->certificates->save($certificate, $request->details(), $request->document(), $request->preview());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Sertifikat tersimpan sebagai Draf.']);

        return to_route('certificates.edit', $certificate);
    }

    public function edit(Certificate $certificate): Response
    {
        return Inertia::render('certificates/edit', [
            'certificate' => [
                'id' => $certificate->id,
                'name' => $certificate->name->toArray(),
                'issuer' => $certificate->issuer,
                'issuedOn' => $certificate->issued_on->toDateString(),
                'expiresOn' => $certificate->expires_on?->toDateString(),
                'credentialId' => $certificate->credential_id,
                'credentialUrl' => $certificate->credential_url,
                'image' => $certificate->image_path === null ? null : [
                    'url' => $certificate->imageUrl(),
                    'width' => $certificate->image_width,
                    'height' => $certificate->image_height,
                ],
                'hasPdf' => $certificate->pdf_path !== null,
                'isExpired' => $certificate->isExpired(),
                'isPublished' => $certificate->isPublished(),
            ],
            'issuers' => $this->issuers(),
        ]);
    }

    public function update(CertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $this->certificates->save($certificate, $request->details(), $request->document(), $request->preview());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Perubahan tersimpan.']);

        return to_route('certificates.edit', $certificate);
    }

    public function destroy(Certificate $certificate): RedirectResponse
    {
        $this->certificates->delete($certificate);

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Sertifikat dihapus.']);

        return to_route('certificates.index');
    }

    /**
     * Suggested while typing, so one issuer is not written in two ways.
     *
     * @return Collection<int, string>
     */
    private function issuers(): Collection
    {
        return Certificate::query()->distinct()->orderBy('issuer')->pluck('issuer');
    }
}
