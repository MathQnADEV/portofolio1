import { router } from '@inertiajs/react';
import { toast } from 'sonner';

type Options<T extends { id: number }> = {
    /** Nama prop halaman yang berisi daftarnya. */
    prop: string;
    items: T[];
    from: number;
    to: number;
    url: string;
};

/**
 * Memindahkan satu isi di sebuah daftar, lalu menyimpan urutan barunya.
 *
 * Layar langsung berubah. Bila server menolak, Inertia mengembalikan urutan lama.
 */
export function saveOrder<T extends { id: number }>({
    prop,
    items,
    from,
    to,
    url,
}: Options<T>): void {
    const sorted = [...items];
    sorted.splice(to, 0, ...sorted.splice(from, 1));

    router
        .optimistic(() => ({ [prop]: sorted }))
        .put(
            url,
            { ids: sorted.map(({ id }) => id) },
            {
                preserveScroll: true,
                onError: (errors) => {
                    toast.error(
                        errors.ids ?? 'Urutannya belum tersimpan. Coba lagi.',
                    );
                },
            },
        );
}
