<?php

namespace App\Models;

use App\Concerns\HasImage;
use App\Enums\Locale;
use App\Services\WebImages;
use App\Support\TranslatedText;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Isi umum situs. Hanya ada satu, jadi selalu diambil lewat `current()`.
 *
 * Gambarnya adalah foto di layar pertama. CV dikelola oleh App\Services\CvFiles, dan gambar Dunia oleh App\Services\WorldImage.
 *
 * @property int $id
 * @property TranslatedText|null $tagline
 * @property TranslatedText|null $about
 * @property string|null $email
 * @property string|null $linkedin_url
 * @property string|null $github_url
 * @property array<string, array{path: string, size: int, uploaded_at: string}>|null $cvs
 * @property string|null $world_original
 * @property string|null $world_large
 * @property string|null $world_small
 * @property int|null $world_horizon
 */
#[Fillable(['tagline', 'about', 'email', 'linkedin_url', 'github_url'])]
class SiteProfile extends Model
{
    use HasImage;

    private const OnlyId = 1;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tagline' => TranslatedText::class,
            'about' => TranslatedText::class,
            'cvs' => 'array',
            'world_horizon' => 'integer',
        ];
    }

    public static function current(): self
    {
        return self::query()->find(self::OnlyId) ?? (new self)->forceFill(['id' => self::OnlyId]);
    }

    /**
     * CV untuk pengunjung dalam bahasa ini. Bila belum ada, dipakai versi Inggris, lalu versi lain yang tersedia.
     *
     * @return array{path: string, size: int, uploaded_at: string}|null
     */
    public function cvFor(Locale $locale): ?array
    {
        $cvs = $this->cvs ?? [];

        return $cvs[$locale->value]
            ?? $cvs[Locale::Fallback->value]
            ?? $cvs[Locale::Source->value]
            ?? array_values($cvs)[0]
            ?? null;
    }

    /**
     * Alamat gambar Dunia untuk desktop dan HP.
     *
     * @return array{large: string, small: string}|null
     */
    public function worldUrls(): ?array
    {
        if ($this->world_large === null || $this->world_small === null) {
            return null;
        }

        $disk = Storage::disk(WebImages::Disk);

        return ['large' => $disk->url($this->world_large), 'small' => $disk->url($this->world_small)];
    }
}
