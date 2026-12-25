<?php

namespace App\Http\Requests;

use App\Concerns\TranslationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FavoriteAnimeRequest extends FormRequest
{
    use TranslationRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->translationRules('title', max: 160),
            ...$this->translationRules('reason', max: 600),
            'official_url' => ['required', 'string', 'url:http,https', 'max:500'],
        ];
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
            'reason.id' => 'alasan',
            'reason.en' => 'alasan versi Inggris',
            'reason.ja' => 'alasan versi Jepang',
            'official_url' => 'tautan resmi',
        ];
    }
}
