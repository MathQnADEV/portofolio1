<?php

namespace App\Http\Requests;

use App\Concerns\TranslationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class ProjectRequest extends FormRequest
{
    use TranslationRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'between:2000,'.(now()->year + 1)],
            ...$this->translationRules('role', max: 120),
            ...$this->translationRules('summary', max: 300),
            ...$this->translationRules('story', max: 8000),
            'technologies' => ['present', 'array', 'max:20'],
            'technologies.*' => ['string', 'max:40'],
            'site_url' => ['nullable', 'string', 'url:http,https', 'max:500'],
            'repo_url' => ['nullable', 'string', 'url:http,https', 'max:500'],
            'poster_color' => ['required', 'string', 'regex:/^#[0-9a-f]{6}$/i'],
            'is_featured' => ['required', 'boolean'],
        ];
    }

    /**
     * Teknologi diketik dalam satu isian, dipisah koma.
     */
    protected function prepareForValidation(): void
    {
        $technologies = $this->input('technologies');

        $this->merge([
            'technologies' => is_string($technologies) || $technologies === null
                ? Str::of((string) $technologies)
                    ->explode(',')
                    ->map(fn (string $name): string => trim($name))
                    ->filter(fn (string $name): bool => $name !== '')
                    ->unique(fn (string $name): string => mb_strtolower($name))
                    ->values()
                    ->all()
                : $technologies,
            'is_featured' => $this->boolean('is_featured'),
        ]);
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'year' => 'tahun',
            'role.id' => 'peran',
            'role.en' => 'peran versi Inggris',
            'role.ja' => 'peran versi Jepang',
            'summary.id' => 'ringkasan',
            'summary.en' => 'ringkasan versi Inggris',
            'summary.ja' => 'ringkasan versi Jepang',
            'story.id' => 'cerita',
            'story.en' => 'cerita versi Inggris',
            'story.ja' => 'cerita versi Jepang',
            'technologies' => 'teknologi',
            'technologies.*' => 'nama teknologi',
            'site_url' => 'tautan situs',
            'repo_url' => 'tautan repo',
            'poster_color' => 'warna poster',
        ];
    }
}
