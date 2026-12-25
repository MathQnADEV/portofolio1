<?php

namespace App\Http\Requests;

use App\Concerns\TranslationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SiteProfileRequest extends FormRequest
{
    use TranslationRules;

    /**
     * Sengaja tidak ada isian nomor telepon (PRD bagian 2).
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->translationRules('tagline', max: 160),
            ...$this->translationRules('about', max: 4000),
            'email' => ['required', 'string', 'email', 'max:255'],
            'linkedin_url' => ['nullable', 'string', 'url:https', 'regex:#^https://([a-z]+\.)?linkedin\.com/#i', 'max:500'],
            'github_url' => ['nullable', 'string', 'url:https', 'regex:#^https://github\.com/#i', 'max:500'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'linkedin_url.regex' => 'Tautan LinkedIn harus berawalan https://www.linkedin.com/.',
            'github_url.regex' => 'Tautan GitHub harus berawalan https://github.com/.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'tagline.id' => 'kalimat pembuka',
            'tagline.en' => 'kalimat pembuka versi Inggris',
            'tagline.ja' => 'kalimat pembuka versi Jepang',
            'about.id' => 'teks About',
            'about.en' => 'teks About versi Inggris',
            'about.ja' => 'teks About versi Jepang',
            'linkedin_url' => 'tautan LinkedIn',
            'github_url' => 'tautan GitHub',
        ];
    }
}
