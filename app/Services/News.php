<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\Certificate;

/**
 * Menyusun Kabar dari isi yang sudah Terbit.
 *
 * @phpstan-type Entry array{key: string, type: string, title: string, text: string}
 */
class News
{
    /**
     * Kabar yang disematkan, dari yang paling baru Terbit.
     *
     * @return list<Entry>
     */
    public function pinned(int $limit): array
    {
        $achievements = Achievement::query()->published()->where('is_pinned', true)->latest('published_at')->limit($limit)->get();
        $certificates = Certificate::query()->published()->where('is_pinned', true)->latest('published_at')->limit($limit)->get();

        $newest = $achievements->toBase()->concat($certificates)->sortByDesc('published_at')->take($limit)->all();

        return array_map($this->entry(...), array_values($newest));
    }

    /**
     * @return Entry
     */
    private function entry(Achievement|Certificate $item): array
    {
        return $item instanceof Achievement
            ? ['key' => "achievement-{$item->id}", 'type' => 'achievement', 'title' => (string) $item->name, 'text' => (string) $item->result]
            : ['key' => "certificate-{$item->id}", 'type' => 'certificate', 'title' => (string) $item->name, 'text' => $item->issuer];
    }
}
