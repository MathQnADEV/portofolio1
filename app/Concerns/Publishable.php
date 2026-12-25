<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

/**
 * Status Draf atau Terbit untuk semua isi situs.
 *
 * Halaman publik wajib mengambil isinya lewat `published()`. Waktu terbitnya dipakai Kabar.
 *
 * @property Carbon|null $published_at
 */
trait Publishable
{
    public function initializePublishable(): void
    {
        $this->mergeCasts(['published_at' => 'datetime']);
    }

    /**
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->whereNotNull('published_at');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null;
    }

    /** Menerbitkan lagi yang sudah Terbit tidak mengubah waktu terbitnya. */
    public function publish(): void
    {
        $this->forceFill(['published_at' => $this->published_at ?? now()])->save();
    }

    public function unpublish(): void
    {
        $this->forceFill(['published_at' => null])->save();
    }
}
