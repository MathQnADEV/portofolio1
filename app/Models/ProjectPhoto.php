<?php

namespace App\Models;

use App\Concerns\Sortable;
use App\Services\WebImages;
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

    /**
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * @return array{url: string, width: int, height: int}
     */
    public function details(): array
    {
        return ['url' => $this->url(), 'width' => $this->width, 'height' => $this->height];
    }

    public function url(): string
    {
        return Storage::disk(WebImages::Disk)->url($this->path);
    }
}
