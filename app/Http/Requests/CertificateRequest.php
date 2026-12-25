<?php

namespace App\Http\Requests;

use App\Concerns\ImageUploadRules;
use App\Concerns\TranslationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;

class CertificateRequest extends FormRequest
{
    use ImageUploadRules, TranslationRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $isPdf = $this->hasPdf();

        return [
            ...$this->translationRules('name', max: 200),
            'issuer' => ['required', 'string', 'max:120'],
            'issued_on' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:2000-01-01',
                'before_or_equal:'.now(config('app.display_timezone'))->toDateString(),
            ],
            'expires_on' => ['nullable', 'date_format:Y-m-d', 'after:issued_on', 'before:2100-01-01'],
            'credential_id' => ['nullable', 'string', 'max:200'],
            'credential_url' => ['nullable', 'string', 'url:http,https', 'max:500'],
            'is_pinned' => ['required', 'boolean'],
            'document' => [
                'nullable',
                ...($isPdf ? ['bail', 'file', 'mimes:pdf', $this->maxSizeRule()] : $this->imageRules()),
            ],
            // PDF tidak bisa ditampilkan langsung, jadi selalu datang bersama gambarnya.
            'preview' => [$isPdf ? 'required' : 'nullable', ...$this->imageRules()],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_pinned' => $this->boolean('is_pinned')]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'issued_on.before_or_equal' => 'Tanggal terbit tidak boleh di masa depan.',
            'issued_on.after_or_equal' => 'Tanggal terbit paling awal tahun 2000.',
            'expires_on.after' => 'Masa berlaku harus berakhir setelah tanggal terbit.',
            'expires_on.before' => 'Masa berlaku paling lama tahun 2099.',
            'preview.required' => 'Gambar untuk PDF ini belum ada. Tunggu sampai gambarnya muncul, atau pilih gambarnya sendiri.',
            ...$this->uploadMessages('document', 'PDF, JPG, PNG, atau WebP'),
            ...$this->uploadMessages('preview'),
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
            'issuer' => 'penerbit',
            'issued_on' => 'tanggal terbit',
            'expires_on' => 'masa berlaku',
            'credential_id' => 'nomor kredensial',
            'credential_url' => 'tautan kredensial',
            'document' => $this->uploadLabel($this->file('document')),
            'preview' => $this->uploadLabel($this->file('preview')),
        ];
    }

    /**
     * Isi Sertifikat tanpa berkasnya.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        /** @var array<string, mixed> $validated */
        $validated = $this->validated();

        return Arr::except($validated, ['document', 'preview']);
    }

    public function document(): ?UploadedFile
    {
        return $this->upload('document');
    }

    public function preview(): ?UploadedFile
    {
        return $this->upload('preview');
    }

    private function hasPdf(): bool
    {
        // Dikenali dari isinya, bukan dari nama filenya.
        return $this->upload('document')?->getMimeType() === 'application/pdf';
    }

    private function upload(string $field): ?UploadedFile
    {
        $upload = $this->file($field);

        return $upload instanceof UploadedFile ? $upload : null;
    }
}
