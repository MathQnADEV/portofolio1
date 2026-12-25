<?php

namespace App\Http\Requests;

use App\Concerns\TranslationRules;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ExperienceRequest extends FormRequest
{
    use TranslationRules;

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $thisMonth = now(config('app.display_timezone'))->format('Y-m');

        return [
            'place' => ['required', 'string', 'max:120'],
            ...$this->translationRules('role', max: 120),
            ...$this->translationRules('story', max: 4000),
            'started_on' => ['required', 'date_format:Y-m', 'after_or_equal:2000-01', "before_or_equal:{$thisMonth}"],
            'is_current' => ['required', 'boolean'],
            'ended_on' => [
                'exclude_if:is_current,true',
                'required',
                'date_format:Y-m',
                'after_or_equal:started_on',
                "before_or_equal:{$thisMonth}",
            ],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_current' => $this->boolean('is_current')]);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'started_on.after_or_equal' => 'Bulan mulai paling awal Januari 2000.',
            'started_on.before_or_equal' => 'Bulan mulai tidak boleh di masa depan.',
            'ended_on.required' => 'Isi bulan selesainya, atau centang Masih berjalan.',
            'ended_on.after_or_equal' => 'Bulan selesai tidak boleh sebelum bulan mulai.',
            'ended_on.before_or_equal' => 'Bulan selesai tidak boleh di masa depan. Bila belum selesai, centang Masih berjalan.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'place' => 'tempat',
            'role.id' => 'peran',
            'role.en' => 'peran versi Inggris',
            'role.ja' => 'peran versi Jepang',
            'story.id' => 'cerita',
            'story.en' => 'cerita versi Inggris',
            'story.ja' => 'cerita versi Jepang',
            'started_on' => 'bulan mulai',
            'ended_on' => 'bulan selesai',
        ];
    }

    /**
     * Isi yang siap disimpan. Bulan disimpan sebagai tanggal pertamanya.
     *
     * @return array<string, mixed>
     */
    public function details(): array
    {
        $endedOn = $this->validated('ended_on');

        return [
            ...$this->safe(['place', 'role', 'story']),
            'started_on' => $this->validated('started_on').'-01',
            'ended_on' => is_string($endedOn) ? "{$endedOn}-01" : null,
        ];
    }
}
