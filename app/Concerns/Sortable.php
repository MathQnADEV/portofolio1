<?php

namespace App\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Isi yang urutannya diatur sendiri lewat kolom `position`.
 *
 * @property int $position
 */
trait Sortable
{
    protected static function bootSortable(): void
    {
        static::creating(function (self $item): void {
            $item->position ??= $item->initialPosition();
        });
    }

    /** Isi baru tampil paling atas sampai urutannya diubah. Ditimpa oleh isi yang masuk dari bawah. */
    protected function initialPosition(): int
    {
        return (int) static::query()->min('position') - 1;
    }

    /**
     * @param  Builder<static>  $query
     */
    #[Scope]
    protected function inOrder(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    /**
     * Menyimpan urutan baru. `$ids` harus memuat semua isi di `$items`, tidak lebih dan tidak kurang,
     * supaya daftar yang sudah usang di layar tidak mengacaukan urutan.
     *
     * @param  Builder<static>|HasMany<static, covariant \Illuminate\Database\Eloquent\Model>  $items
     * @param  list<int>  $ids
     *
     * @throws ValidationException
     */
    public static function saveOrder(Builder|HasMany $items, array $ids): void
    {
        DB::transaction(function () use ($items, $ids): void {
            $current = $items->lockForUpdate()->get()->keyBy('id');

            if ($current->keys()->sort()->values()->all() !== collect($ids)->sort()->values()->all()) {
                throw ValidationException::withMessages([
                    'ids' => 'Daftarnya baru saja berubah. Muat ulang halaman ini, lalu coba lagi.',
                ]);
            }

            foreach ($ids as $index => $id) {
                $current[$id]->forceFill(['position' => $index + 1])->save();
            }
        });
    }
}
