<?php

namespace App\Http\Requests;

use App\Concerns\ImageUploadRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

/**
 * Satu gambar untuk isi yang sudah tersimpan.
 */
class ImageRequest extends FormRequest
{
    use ImageUploadRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['image' => ['required', ...$this->imageRules()]];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['image.required' => 'Pilih gambarnya dulu.', ...$this->uploadMessages('image')];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['image' => $this->uploadLabel($this->file('image'))];
    }

    public function upload(): UploadedFile
    {
        /** @var UploadedFile $image */
        $image = $this->validated('image');

        return $image;
    }
}
