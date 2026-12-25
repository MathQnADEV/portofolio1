<?php

namespace App\Concerns;

use Illuminate\Http\UploadedFile;

/**
 * Batas dan pesan yang sama untuk semua unggahan gambar di panel admin.
 */
trait ImageUploadRules
{
    private const MaxMegabytes = 15;

    private const MaxPixels = 6000;

    /**
     * @return list<string>
     */
    protected function imageRules(): array
    {
        return [
            'bail',
            'file',
            'mimes:jpg,jpeg,png,webp',
            $this->maxSizeRule(),
            'dimensions:max_width='.self::MaxPixels.',max_height='.self::MaxPixels,
        ];
    }

    protected function maxSizeRule(): string
    {
        return 'max:'.self::MaxMegabytes * 1024;
    }

    /**
     * @return array<string, string>
     */
    protected function uploadMessages(string $field, string $accepted = 'gambar JPG, PNG, atau WebP'): array
    {
        return [
            "{$field}.file" => ':Attribute gagal diunggah.',
            "{$field}.uploaded" => ':Attribute gagal diunggah. Ukurannya mungkin terlalu besar untuk server.',
            "{$field}.mimes" => ":Attribute bukan {$accepted}.",
            "{$field}.max" => ':Attribute lebih besar dari '.self::MaxMegabytes.' MB.',
            "{$field}.dimensions" => ':Attribute tidak bisa dibaca, atau sisinya lebih dari '.self::MaxPixels.' piksel.',
        ];
    }

    /** Menyebut nama filenya, supaya jelas file mana yang bermasalah. */
    protected function uploadLabel(mixed $upload): string
    {
        return $upload instanceof UploadedFile ? "file \"{$upload->getClientOriginalName()}\"" : 'file';
    }
}
