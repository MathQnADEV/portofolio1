<?php

namespace App\Http\Requests;

use App\Concerns\ImageUploadRules;
use App\Models\SiteProfile;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class WorldRequest extends FormRequest
{
    use ImageUploadRules;

    private const MinPixels = 1200;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'image' => [
                SiteProfile::current()->world_original === null ? 'required' : 'nullable',
                ...$this->imageRules(minPixels: self::MinPixels),
            ],
            'horizon' => ['required', 'integer', 'between:40,90'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'image.required' => 'Pilih gambar Dunia dulu.',
            ...$this->uploadMessages('image'),
            'image.dimensions' => ':Attribute tidak bisa dibaca, atau sisinya di luar '.self::MinPixels.' sampai '.self::MaxPixels.' piksel.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['image' => $this->uploadLabel($this->file('image')), 'horizon' => 'ukuran daratan'];
    }

    public function upload(): ?UploadedFile
    {
        $image = $this->file('image');

        return $image instanceof UploadedFile ? $image : null;
    }
}
