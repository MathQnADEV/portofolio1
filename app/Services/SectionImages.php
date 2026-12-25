<?php

namespace App\Services;

use App\Exceptions\ActionRefused;
use App\Models\Section;
use App\Models\SectionItem;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Satu-satunya tempat yang mengganti gambar dan menghapus Bagian beserta isinya, supaya file dan barisnya selalu sejalan.
 *
 * File selalu dihapus setelah database selesai. Bila gagal, yang tersisa hanya file yang tidak dipakai lagi.
 */
class SectionImages
{
    private const Folder = 'sections';

    public function __construct(private readonly WebImages $images) {}

    /**
     * @throws ValidationException
     */
    public function replace(Section|SectionItem $owner, UploadedFile $upload): void
    {
        $old = $owner->image_path;
        $image = $this->images->store($upload, self::Folder, 'image');

        try {
            $owner->forceFill([
                'image_path' => $image['path'],
                'image_width' => $image['width'],
                'image_height' => $image['height'],
            ])->save();
        } catch (Throwable $exception) {
            $this->images->delete([$image['path']]);

            throw $exception;
        }

        $this->images->delete([$old]);
    }

    public function remove(Section|SectionItem $owner): void
    {
        $old = $owner->image_path;

        $owner->forceFill(['image_path' => null, 'image_width' => null, 'image_height' => null])->save();

        $this->images->delete([$old]);
    }

    public function deleteItem(SectionItem $item): void
    {
        $item->delete();

        $this->images->delete([$item->image_path]);
    }

    /**
     * @throws ActionRefused
     */
    public function deleteSection(Section $section): void
    {
        $section->ensureCanBeDeleted();

        /** @var list<string|null> $paths */
        $paths = $section->items()->pluck('image_path')->push($section->image_path)->all();

        $section->delete();

        $this->images->delete($paths);
    }
}
