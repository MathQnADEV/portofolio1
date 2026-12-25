<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class ProjectPhotoRequest extends FormRequest
{
    private const MaxPerUpload = 10;

    private const MaxMegabytes = 15;

    private const MaxPixels = 6000;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'photos' => ['required', 'array', 'list', 'max:'.self::MaxPerUpload],
            'photos.*' => [
                'bail',
                'file',
                'mimes:jpg,jpeg,png,webp',
                'max:'.self::MaxMegabytes * 1024,
                'dimensions:max_width='.self::MaxPixels.',max_height='.self::MaxPixels,
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'photos.required' => 'Pilih foto dulu.',
            'photos.max' => 'Sekali unggah paling banyak '.self::MaxPerUpload.' foto.',
            'photos.*.file' => ':Attribute gagal diunggah.',
            'photos.*.uploaded' => ':Attribute gagal diunggah. Ukurannya mungkin terlalu besar untuk server.',
            'photos.*.mimes' => ':Attribute bukan foto JPG, PNG, atau WebP.',
            'photos.*.max' => ':Attribute lebih besar dari '.self::MaxMegabytes.' MB.',
            'photos.*.dimensions' => ':Attribute tidak bisa dibaca, atau sisinya lebih dari '.self::MaxPixels.' piksel.',
        ];
    }

    /**
     * Menyebut nama filenya, supaya jelas foto mana yang bermasalah.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $names = [];

        foreach ((array) $this->file('photos') as $index => $photo) {
            if ($photo instanceof UploadedFile) {
                $names["photos.{$index}"] = "file \"{$photo->getClientOriginalName()}\"";
            }
        }

        return $names;
    }

    /**
     * @return array<int, UploadedFile>
     */
    public function photos(): array
    {
        /** @var array<int, UploadedFile> */
        return $this->validated('photos');
    }
}
