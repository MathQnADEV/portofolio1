<?php

namespace App\Http\Requests;

/**
 * Gambar yang latarnya transparan, seperti Tokoh. JPG tidak bisa transparan, jadi akan tampil sebagai kotak.
 */
class CutoutImageRequest extends ImageRequest
{
    public function rules(): array
    {
        return ['image' => ['required', ...$this->imageRules(types: 'png,webp')]];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            ...$this->uploadMessages('image', accepted: 'gambar PNG atau WebP. JPG tidak bisa punya latar transparan'),
        ];
    }
}
