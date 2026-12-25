<?php

namespace App\Http\Requests;

use App\Concerns\ImageUploadRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class CvRequest extends FormRequest
{
    use ImageUploadRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return ['cv' => ['required', 'bail', 'file', 'mimes:pdf', $this->maxSizeRule()]];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['cv.required' => 'Pilih file CV dulu.', ...$this->uploadMessages('cv', 'PDF')];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['cv' => $this->uploadLabel($this->file('cv'))];
    }

    public function cv(): UploadedFile
    {
        /** @var UploadedFile */
        return $this->validated('cv');
    }
}
