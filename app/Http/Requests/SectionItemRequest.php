<?php

namespace App\Http\Requests;

use App\Concerns\TranslationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SectionItemRequest extends FormRequest
{
    use TranslationRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->translationRules('title', max: 120),
            ...$this->translationRules('text', max: 2000, required: false),
            'url' => ['nullable', 'string', 'url:http,https', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['text.id.required_with' => 'Isi juga teks versi Indonesianya, karena itu yang tampil bila terjemahannya kosong.'];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title.id' => 'judul',
            'title.en' => 'judul versi Inggris',
            'title.ja' => 'judul versi Jepang',
            'text.id' => 'teks',
            'text.en' => 'teks versi Inggris',
            'text.ja' => 'teks versi Jepang',
            'url' => 'tautan',
        ];
    }
}
