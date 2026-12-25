<?php

namespace App\Support;

use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\SectionItem;
use Carbon\CarbonInterface;
use Illuminate\Contracts\Support\Arrayable;

/**
 * Satu isi di halaman depan. Bentuknya sama dari sumber mana pun, jadi bisa tampil di semua Tata letak.
 *
 * Teksnya mengikuti bahasa halaman, dan hanya yang boleh dilihat pengunjung yang ada di sini.
 *
 * @phpstan-type Image array{url: string, width: int|null, height: int|null}
 * @phpstan-type EntryArray array{key: string, type: string, date: string|null, title: string|null, text: string|null, detail: string|null, image: Image|null, color: string|null, url: string|null}
 *
 * @implements Arrayable<string, mixed>
 */
final readonly class Entry implements Arrayable
{
    /**
     * @param  string  $key  Pembeda di dalam satu daftar
     * @param  string  $type  Jenis isinya, untuk label
     * @param  string|null  $title  Hanya kosong untuk teks About
     * @param  string|null  $text  Satu baris di bawah judul
     * @param  string|null  $detail  Tulisan panjang. Alineanya dipisah baris kosong
     * @param  Image|null  $image
     * @param  string|null  $color  Warna poster
     * @param  string|null  $url  Halaman lain di situs ini bila diawali garis miring, selain itu situs luar
     */
    private function __construct(
        public string $key,
        public string $type,
        public ?string $title = null,
        public ?string $text = null,
        public ?string $detail = null,
        public ?CarbonInterface $publishedAt = null,
        public ?array $image = null,
        public ?string $color = null,
        public ?string $url = null,
    ) {}

    public static function project(Project $project): self
    {
        return new self(
            key: "project-{$project->id}",
            type: 'project',
            title: $project->name,
            text: (string) $project->role,
            detail: (string) $project->summary,
            publishedAt: $project->published_at,
            image: $project->photos->first()?->details(),
            color: $project->poster_color,
            url: route('site.projects.show', ['locale' => app()->getLocale(), 'slug' => $project->slug], absolute: false),
        );
    }

    public static function achievement(Achievement $achievement): self
    {
        return new self(
            key: "achievement-{$achievement->id}",
            type: 'achievement',
            title: (string) $achievement->name,
            text: (string) $achievement->result,
            detail: "{$achievement->organizer}, {$achievement->year}",
            publishedAt: $achievement->published_at,
            image: $achievement->cardImage(),
            url: $achievement->proof_url,
        );
    }

    public static function certificate(Certificate $certificate): self
    {
        return new self(
            key: "certificate-{$certificate->id}",
            type: 'certificate',
            title: (string) $certificate->name,
            text: $certificate->issuer,
            publishedAt: $certificate->published_at,
            image: $certificate->imageDetails(),
            url: $certificate->credential_url,
        );
    }

    public static function item(SectionItem $item): self
    {
        return new self(
            key: "item-{$item->id}",
            type: 'item',
            title: (string) $item->title,
            detail: $item->text === null ? null : (string) $item->text,
            image: $item->imageDetails(),
            url: $item->url,
        );
    }

    public static function about(TranslatedText $about): self
    {
        return new self(key: 'about', type: 'about', detail: (string) $about);
    }

    /**
     * @return EntryArray
     */
    public function toArray(): array
    {
        return [
            'key' => $this->key,
            'type' => $this->type,
            'date' => $this->publishedAt?->timezone(config('app.display_timezone'))->toDateString(),
            'title' => $this->title,
            'text' => $this->text,
            'detail' => $this->detail,
            'image' => $this->image,
            'color' => $this->color,
            'url' => $this->url,
        ];
    }
}
