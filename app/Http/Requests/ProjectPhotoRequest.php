<?php

namespace App\Http\Requests;

use App\Concerns\ImageUploadRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class ProjectPhotoRequest extends FormRequest
{
    use ImageUploadRules;

    private const MaxPerUpload = 10;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'photos' => ['required', 'array', 'list', 'max:'.self::MaxPerUpload],
            'photos.*' => $this->imageRules(),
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
            ...$this->uploadMessages('photos.*'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $names = [];

        foreach ((array) $this->file('photos') as $index => $photo) {
            $names["photos.{$index}"] = $this->uploadLabel($photo);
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
