<?php

namespace App\Http\Requests;

use App\Concerns\TranslationRules;
use App\Models\Achievement;
use App\Models\Certificate;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class AchievementRequest extends FormRequest
{
    use TranslationRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...$this->translationRules('name', max: 160),
            ...$this->translationRules('result', max: 160),
            'organizer' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'between:2000,'.(now()->year + 1)],
            'is_team' => ['required', 'boolean'],
            'is_pinned' => ['required', 'boolean'],
            'certificate_id' => ['nullable', 'integer', Rule::exists(Certificate::class, 'id')],
            'proof_url' => ['nullable', 'string', 'url:http,https', 'max:500'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_pinned' => $this->boolean('is_pinned')]);
    }

    /**
     * Prestasi yang sudah Terbit tidak boleh disimpan tanpa bukti yang bisa dilihat pengunjung.
     *
     * @return list<Closure(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $current = $this->route('achievement');

                if ($validator->errors()->isNotEmpty() || ! $current instanceof Achievement || ! $current->isPublished()) {
                    return;
                }

                $changed = $current->replicate()->fill($this->safe(['certificate_id', 'proof_url']))->unsetRelations();

                if (! $changed->hasVisibleProof()) {
                    $validator->errors()->add('proof_url', 'Prestasi ini sudah Terbit, jadi harus tetap punya bukti: tautan, atau Sertifikat yang sudah Terbit.');
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name.id' => 'nama',
            'name.en' => 'nama versi Inggris',
            'name.ja' => 'nama versi Jepang',
            'result.id' => 'hasil',
            'result.en' => 'hasil versi Inggris',
            'result.ja' => 'hasil versi Jepang',
            'organizer' => 'penyelenggara',
            'year' => 'tahun',
            'is_team' => 'sendiri atau tim',
            'certificate_id' => 'sertifikat',
            'proof_url' => 'tautan bukti',
        ];
    }
}
