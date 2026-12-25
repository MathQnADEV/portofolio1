<?php

namespace App\Models;

use App\Concerns\Publishable;
use App\Concerns\Sortable;
use App\Support\TranslatedText;
use Database\Factories\FavoriteAnimeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Sengaja tanpa gambar, karena gambarnya milik pihak lain.
 *
 * @property int $id
 * @property TranslatedText $title
 * @property TranslatedText $reason
 * @property string $official_url
 */
#[Fillable(['title', 'reason', 'official_url'])]
class FavoriteAnime extends Model
{
    /** @use HasFactory<FavoriteAnimeFactory> */
    use HasFactory, Publishable, Sortable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'title' => TranslatedText::class,
            'reason' => TranslatedText::class,
        ];
    }
}
