<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Satu-satunya tempat yang menambah dan menghapus foto Proyek, supaya file dan barisnya selalu sejalan.
 *
 * File selalu dihapus setelah database selesai. Bila gagal, yang tersisa hanya file yang tidak dipakai lagi.
 */
class ProjectPhotos
{
    public function __construct(private readonly WebImages $images) {}

    /**
     * @param  array<int, UploadedFile>  $uploads
     *
     * @throws ValidationException
     */
    public function add(Project $project, array $uploads): void
    {
        $stored = [];

        try {
            foreach ($uploads as $index => $upload) {
                $stored[] = $this->images->store($upload, 'projects', "photos.{$index}");
            }

            DB::transaction(function () use ($project, $stored): void {
                $last = (int) $project->photos()->max('position');

                foreach ($stored as $index => $photo) {
                    $project->photos()->create([...$photo, 'position' => $last + $index + 1]);
                }
            });
        } catch (Throwable $exception) {
            $this->images->delete(array_column($stored, 'path'));

            throw $exception;
        }
    }

    public function remove(ProjectPhoto $photo): void
    {
        $photo->delete();

        $this->images->delete([$photo->path]);
    }

    public function deleteProject(Project $project): void
    {
        /** @var list<string> $paths */
        $paths = $project->photos()->pluck('path')->all();

        $project->delete();

        $this->images->delete($paths);
    }
}
