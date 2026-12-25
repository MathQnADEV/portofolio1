<?php

namespace App\Services;

use App\Enums\Locale;
use App\Models\SiteProfile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * File CV, satu untuk tiap bahasa. Disimpan di disk tertutup dan diunduh lewat alamat yang tidak pernah berubah.
 */
class CvFiles
{
    public const Disk = 'local';

    public function replace(SiteProfile $profile, Locale $locale, UploadedFile $upload): void
    {
        $path = $upload->store('cv', self::Disk) ?: throw new RuntimeException('CV gagal disimpan ke disk.');

        $this->save($profile, $locale, [
            'path' => $path,
            'size' => (int) $upload->getSize(),
            'uploaded_at' => now()->toIso8601String(),
        ]);
    }

    public function remove(SiteProfile $profile, Locale $locale): void
    {
        $this->save($profile, $locale, null);
    }

    /**
     * @param  array{path: string, size: int, uploaded_at: string}|null  $file
     */
    private function save(SiteProfile $profile, Locale $locale, ?array $file): void
    {
        $current = $profile->cvs ?? [];
        $old = $current[$locale->value]['path'] ?? null;

        $profile->forceFill([
            'cvs' => $file === null ? Arr::except($current, $locale->value) : [...$current, $locale->value => $file],
        ])->save();

        if ($old !== null) {
            Storage::disk(self::Disk)->delete($old);
        }
    }
}
