<?php

namespace App\Models;

use App\Concerns\Publishable;
use App\Concerns\Sortable;
use App\Support\TranslatedText;
use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * Karya Shaquille. Status dan urutannya tidak bisa diisi lewat formulir, lihat Publishable dan Sortable.
 *
 * @property int $id
 * @property string $name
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

    protected static function booted(): void
    {
        // Proyek baru tampil paling atas sampai urutannya diubah.
        static::creating(function (Project $project): void {
            $project->position ??= (int) static::query()->min('position') - 1;
        });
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
}
