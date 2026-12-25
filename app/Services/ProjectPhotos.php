<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Image\ImageException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

/**
 * Satu-satunya tempat yang menambah dan menghapus foto Proyek, supaya file dan barisnya selalu sejalan.
 */
class ProjectPhotos
{
    /** Sisi terpanjang foto yang disimpan, dalam piksel. */
    public const MaxSide = 1920;

    private const Quality = 82;

    /** Cukup untuk foto 6000 x 6000 piksel yang harus diputar. */
    private const MemoryLimit = '512M';

    /**
     * @param  array<int, UploadedFile>  $uploads
     *
     * @throws ValidationException
     */
    public function add(Project $project, array $uploads): void
    {
        $this->makeRoomForLargeImages();

        $stored = [];

        try {
            foreach ($uploads as $index => $upload) {
                $stored[] = $this->store($upload, $index);
            }

            DB::transaction(function () use ($project, $stored): void {
                $last = (int) $project->photos()->max('position');

                foreach ($stored as $index => $photo) {
                    $project->photos()->create([...$photo, 'position' => $last + $index + 1]);
                }
            });
        } catch (Throwable $exception) {
            $this->deleteFiles(array_column($stored, 'path'));

            throw $exception;
        }
    }

    public function remove(ProjectPhoto $photo): void
    {
        $photo->delete();

        $this->deleteFiles([$photo->path]);
    }

    public function deleteProject(Project $project): void
    {
        $paths = $project->photos()->pluck('path')->all();

        $project->delete();

        $this->deleteFiles($paths);
    }

    /**
     * Meluruskan, mengecilkan, dan mengubah foto ke WebP. Data asli seperti lokasi pemotretan ikut terbuang.
     *
     * @return array{path: string, width: int, height: int}
     *
     * @throws ValidationException
     */
    private function store(UploadedFile $upload, int $index): array
    {
        $image = Image::fromUpload($upload)
            ->orient()
            ->scale(self::MaxSide, self::MaxSide)
            ->toWebp()
            ->quality(self::Quality);

        try {
            [$width, $height] = $image->dimensions();
        } catch (ImageException) {
            throw ValidationException::withMessages([
                "photos.{$index}" => "Foto \"{$upload->getClientOriginalName()}\" rusak atau tidak bisa dibaca.",
            ]);
        }

        $path = $image->store('projects', ProjectPhoto::Disk);

        if ($path === false) {
            throw new RuntimeException('Foto gagal disimpan ke disk.');
        }

        return ['path' => $path, 'width' => $width, 'height' => $height];
    }

    /**
     * File dihapus setelah database selesai. Bila gagal, yang tersisa hanya file yang tidak dipakai lagi.
     *
     * @param  array<array-key, mixed>  $paths
     */
    private function deleteFiles(array $paths): void
    {
        if ($paths !== []) {
            Storage::disk(ProjectPhoto::Disk)->delete($paths);
        }
    }

    private function makeRoomForLargeImages(): void
    {
        $current = ini_parse_quantity((string) ini_get('memory_limit'));

        if ($current > 0 && $current < ini_parse_quantity(self::MemoryLimit)) {
            ini_set('memory_limit', self::MemoryLimit);
        }

        set_time_limit(120);
    }
}
