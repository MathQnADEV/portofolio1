<?php

namespace App\Services;

use App\Models\Achievement;
use App\Models\Certificate;
use App\Models\Project;
use App\Support\Entry;

/**
 * Menyusun Kabar dari isi yang sudah Terbit, dari yang paling baru.
 */
class News
{
    /**
     * @return list<Entry>
     */
    public function latest(int $limit): array
    {
        $projects = Project::query()->published()->latest('published_at')->with('photos')->limit($limit)->get();
        $achievements = Achievement::query()->published()->latest('published_at')->with('certificate')->limit($limit)->get();
        $certificates = Certificate::query()->published()->latest('published_at')->limit($limit)->get();

        return $this->newest($limit, [
            ...$projects->map(Entry::project(...)),
            ...$achievements->map(Entry::achievement(...)),
            ...$certificates->map(Entry::certificate(...)),
        ]);
    }

    /**
     * Hanya yang disematkan. Proyek punya tanda unggulannya sendiri.
     *
     * @return list<Entry>
     */
    public function pinned(int $limit): array
    {
        $achievements = Achievement::query()->published()->where('is_pinned', true)
            ->latest('published_at')->with('certificate')->limit($limit)->get();
        $certificates = Certificate::query()->published()->where('is_pinned', true)
            ->latest('published_at')->limit($limit)->get();

        return $this->newest($limit, [
            ...$achievements->map(Entry::achievement(...)),
            ...$certificates->map(Entry::certificate(...)),
        ]);
    }

    /**
     * @param  array<int, Entry>  $entries
     * @return list<Entry>
     */
    private function newest(int $limit, array $entries): array
    {
        usort($entries, fn (Entry $a, Entry $b): int => $b->publishedAt <=> $a->publishedAt);

        return array_slice($entries, 0, $limit);
    }
}
