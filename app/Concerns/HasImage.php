<?php

namespace App\Concerns;

use App\Services\WebImages;
use Illuminate\Support\Facades\Storage;

/**
 * Isi yang punya satu gambar untuk pengunjung, disimpan lewat App\Services\WebImages.
 *
 * @property string|null $image_path
 * @property int|null $image_width
 * @property int|null $image_height
 */
trait HasImage
{
    /**
     * @return array{url: string, width: int|null, height: int|null}|null
     */
    public function imageDetails(): ?array
    {
        return $this->image_path === null ? null : [
            'url' => Storage::disk(WebImages::Disk)->url($this->image_path),
            'width' => $this->image_width,
            'height' => $this->image_height,
        ];
    }
}
