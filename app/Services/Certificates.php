<?php

namespace App\Services;

use App\Models\Certificate;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * Menyimpan dan menghapus Sertifikat beserta gambar dan PDF-nya.
 *
 * Pengunjung hanya mendapat gambarnya. PDF asli disimpan di disk tertutup karena sering memuat data pribadi.
 */
class Certificates
{
    public const PdfDisk = 'local';

    private const Folder = 'certificates';

    public function __construct(private readonly WebImages $images) {}

    /**
     * @param  array<string, mixed>  $attributes
     * @param  UploadedFile|null  $document  Gambar atau PDF yang menggantikan berkas lama
     * @param  UploadedFile|null  $preview  Gambar untuk PDF, atau pengganti gambar yang sudah ada
     *
     * @throws ValidationException
     */
    public function save(Certificate $certificate, array $attributes, ?UploadedFile $document = null, ?UploadedFile $preview = null): void
    {
        $isPdf = $document?->getMimeType() === 'application/pdf';
        $image = null;
        $pdf = null;

        try {
            if ($document !== null && ! $isPdf) {
                $image = $this->images->store($document, self::Folder, 'document');
            } elseif ($preview !== null) {
                $image = $this->images->store($preview, self::Folder, 'preview');
            }

            if ($document !== null && $isPdf) {
                $pdf = $document->store(self::Folder, self::PdfDisk)
                    ?: throw new RuntimeException('PDF gagal disimpan ke disk.');
            }

            $certificate->fill($attributes);

            if ($image !== null) {
                $certificate->forceFill([
                    'image_path' => $image['path'],
                    'image_width' => $image['width'],
                    'image_height' => $image['height'],
                ]);
            }

            // Berkas baru selalu menggantikan PDF lama, walau berkas barunya berupa gambar.
            if ($document !== null) {
                $certificate->forceFill(['pdf_path' => $pdf]);
            }

            /** @var array{image_path?: string|null, pdf_path?: string|null} $before */
            $before = $certificate->getOriginal();
            $certificate->save();
        } catch (Throwable $exception) {
            $this->deleteFiles($image['path'] ?? null, $pdf);

            throw $exception;
        }

        $this->deleteFiles(
            $certificate->wasChanged('image_path') ? $before['image_path'] ?? null : null,
            $certificate->wasChanged('pdf_path') ? $before['pdf_path'] ?? null : null,
        );
    }

    public function delete(Certificate $certificate): void
    {
        $certificate->ensureCanBeHidden();
        $certificate->delete();

        $this->deleteFiles($certificate->image_path, $certificate->pdf_path);
    }

    private function deleteFiles(?string $image, ?string $pdf): void
    {
        $this->images->delete([$image]);

        if ($pdf !== null) {
            Storage::disk(self::PdfDisk)->delete($pdf);
        }
    }
}
