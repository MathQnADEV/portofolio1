<?php

namespace App\Models;

use App\Concerns\Publishable;
use App\Concerns\Sortable;
use App\Support\TranslatedText;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Karya Shaquille. Status dan urutannya tidak bisa diisi lewat formulir, lihat Publishable dan Sortable.
 *
 * Alamatnya di situs (`slug`) mengikuti namanya selama Draf, dan tetap sesudah Terbit supaya
 * tautan yang sudah dibagikan tidak rusak.
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property int $year
 * @property TranslatedText $role
 * @property TranslatedText $summary
 * @property TranslatedText $story
 * @property list<string> $technologies
 * @property string|null $site_url
 * @property string|null $repo_url
 * @property string $poster_color
 * @property bool $is_featured
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'year', 'role', 'summary', 'story', 'technologies', 'site_url', 'repo_url', 'poster_color', 'is_featured'])]
class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, Publishable, Sortable;

    protected static function booted(): void
    {
        static::saving(function (self $project): void {
            if (! $project->exists || ($project->isDirty('name') && ! $project->isPublished())) {
                $project->slug = $project->availableSlug();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'role' => TranslatedText::class,
            'summary' => TranslatedText::class,
            'story' => TranslatedText::class,
            'technologies' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    /**
     * Foto pertama adalah sampulnya.
     *
     * @return HasMany<ProjectPhoto, $this>
     */
    public function photos(): HasMany
    {
        return $this->hasMany(ProjectPhoto::class)->inOrder();
    }

    /**
     * Urutan yang dilihat pengunjung: unggulan di depan, lalu urutan dari panel.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function featuredFirst(Builder $query): void
    {
        $query->orderByDesc('is_featured')->inOrder();
    }

    /** Namanya dalam bentuk alamat, ditambah angka bila sudah dipakai Proyek lain. */
    private function availableSlug(): string
    {
        $name = rtrim(Str::limit(Str::slug($this->name), 100, ''), '-') ?: 'project';
        $slug = $name;

        for ($number = 2; self::query()->where('slug', $slug)->whereKeyNot($this->getKey())->exists(); $number++) {
            $slug = "{$name}-{$number}";
        }

        return $slug;
    }
}
