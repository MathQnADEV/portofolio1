<?php

namespace App\Models;

use App\Concerns\Sortable;
use Database\Factories\ProjectPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

/**
 * Foto sebuah Proyek. File dan barisnya dikelola bersama oleh App\Services\ProjectPhotos.
 *
 * @property int $id
 * @property int $project_id
 * @property string $path
 * @property int $width
 * @property int $height
 * @property-read Project $project
 */
#[Fillable(['path', 'width', 'height', 'position'])]
class ProjectPhoto extends Model
{
    /** @use HasFactory<ProjectPhotoFactory> */
    use HasFactory, Sortable;

    /** Disk tempat fotonya disimpan. */
    public const Disk = 'public';

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function url(): string
    {
        return Storage::disk(self::Disk)->url($this->path);
    }
}
