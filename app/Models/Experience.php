<?php

namespace App\Models;

use App\Concerns\Publishable;
use App\Support\TranslatedText;
use Database\Factories\ExperienceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Satu masa kerja atau kegiatan. Selalu urut dari yang terbaru.
 *
 * @property int $id
 * @property string $place
 * @property TranslatedText $role
 * @property TranslatedText $story
 * @property Carbon $started_on
 * @property Carbon|null $ended_on
 */
#[Fillable(['place', 'role', 'story', 'started_on', 'ended_on'])]
class Experience extends Model
{
    /** @use HasFactory<ExperienceFactory> */
    use HasFactory, Publishable;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => TranslatedText::class,
            'story' => TranslatedText::class,
            'started_on' => 'date',
            'ended_on' => 'date',
        ];
    }

    /**
     * Yang masih berjalan paling atas, lalu yang paling baru selesai.
     *
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function newestFirst(Builder $query): void
    {
        $query->orderByRaw('ended_on is null desc')
            ->orderByDesc('ended_on')
            ->orderByDesc('started_on')
            ->orderByDesc('id');
    }

    public function isCurrent(): bool
    {
        return $this->ended_on === null;
    }
}
