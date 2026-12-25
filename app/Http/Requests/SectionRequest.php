<?php

namespace App\Http\Requests;

use App\Concerns\TranslationRules;
use App\Enums\Accent;
use App\Enums\SectionLayout;
use App\Enums\SectionSource;
use App\Models\Section;
use App\Rules\WithoutPhoneNumber;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SectionRequest extends FormRequest
{
    use TranslationRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $section = $this->route('section');
        $isBuiltIn = $section instanceof Section && $section->is_built_in;
        $source = $isBuiltIn ? $section->source : SectionSource::tryFrom((string) $this->string('source'));

        return [
            'title' => ['required', 'string', 'max:24', new WithoutPhoneNumber],
            ...$this->translationRules('subtitle', max: 60),
            // Sumber isi Bagian bawaan tetap, karena itulah yang membuatnya bawaan.
            'source' => $isBuiltIn
                ? ['exclude']
                : ['required', Rule::enum(SectionSource::class)->except([SectionSource::About])],
            // Teks About hanya satu tulisan panjang, jadi hanya cocok sebagai Cerita.
            'layout' => $source === SectionSource::About
                ? ['exclude']
                : ['required', Rule::enum(SectionLayout::class)],
            'item_limit' => $source?->isList() === true
                ? ['required', 'integer', 'between:1,12']
                : ['exclude'],
            'accent' => ['required', Rule::enum(Accent::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul besar',
            'subtitle.id' => 'judul kecil',
            'subtitle.en' => 'judul kecil versi Inggris',
            'subtitle.ja' => 'judul kecil versi Jepang',
            'source' => 'sumber isi',
            'layout' => 'tata letak',
            'item_limit' => 'jumlah isi',
            'accent' => 'warna aksen',
        ];
    }
}
