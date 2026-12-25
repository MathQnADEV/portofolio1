<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\Section;
use App\Models\SectionItem;
use App\Models\SiteProfile;
use App\Support\ImageMemory;
use Illuminate\Http\UploadedFile;
use Illuminate\Image\ImageException;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * Menyimpan gambar unggahan dalam bentuk yang siap tampil di situs.
 */
class WebImages
{
    /** Bisa dibuka semua orang yang tahu alamatnya. */
    public const Disk = 'public';

    /** Sisi terpanjang gambar yang disimpan, dalam piksel. */
    public const MaxSide = 1920;

    private const Quality = 82;

    /**
     * Meluruskan, mengecilkan, dan mengubah gambar ke WebP. Data asli seperti lokasi pemotretan ikut terbuang.
     *
     * @param  string  $field  Nama isian yang diberi pesan bila gambarnya rusak
     * @return array{path: string, width: int, height: int}
     *
     * @throws ValidationException
     */
    public function store(UploadedFile $upload, string $folder, string $field): array
    {
        ImageMemory::raise();

        $image = Image::fromUpload($upload)
            ->orient()
            ->scale(self::MaxSide, self::MaxSide)
            ->toWebp()
            ->quality(self::Quality);

        try {
            [$width, $height] = $image->dimensions();
        } catch (ImageException) {
            throw ValidationException::withMessages([
                $field => "File \"{$upload->getClientOriginalName()}\" rusak atau tidak bisa dibaca.",
            ]);
        }

        $path = $image->store($folder, self::Disk);

        if ($path === false) {
            throw new RuntimeException('Gambar gagal disimpan ke disk.');
        }

        return ['path' => $path, 'width' => $width, 'height' => $height];
    }

    /**
     * Mengganti gambar milik sebuah isi, lihat App\Concerns\HasImage.
     *
     * File lama dihapus setelah database selesai. Bila gagal, yang tersisa hanya file yang tidak dipakai lagi.
     *
     * @throws ValidationException
     */
    public function replace(Achievement|Section|SectionItem|SiteProfile $owner, UploadedFile $upload, string $folder): void
    {
        $old = $owner->image_path;
        $image = $this->store($upload, $folder, 'image');

        try {
            $owner->forceFill([
                'image_path' => $image['path'],
                'image_width' => $image['width'],
                'image_height' => $image['height'],
            ])->save();
        } catch (Throwable $exception) {
            $this->delete([$image['path']]);

            throw $exception;
        }

        $this->delete([$old]);
    }

    public function remove(Achievement|Section|SectionItem|SiteProfile $owner): void
    {
        $old = $owner->image_path;

        $owner->forceFill(['image_path' => null, 'image_width' => null, 'image_height' => null])->save();

        $this->delete([$old]);
    }

    /**
     * @param  array<array-key, string|null>  $paths
     */
    public function delete(array $paths): void
    {
        $paths = array_filter($paths);

        if ($paths !== []) {
            Storage::disk(self::Disk)->delete($paths);
        }
    }
}
