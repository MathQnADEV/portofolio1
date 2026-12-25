import { useState } from 'react';

const PER_PAGE = 10;

type Pagination<T> = {
    items: T[];
    page: number;
    pages: number;
    first: number;
    total: number;
    open: (page: number) => void;
};

/**
 * Membagi daftar menjadi halaman berisi sepuluh. Setiap kali `filter` berubah,
 * daftarnya kembali ke halaman pertama.
 */
export function usePagination<T>(all: T[], filter: string): Pagination<T> {
    const [position, setPosition] = useState({ page: 1, filter });
    const pages = Math.max(1, Math.ceil(all.length / PER_PAGE));
    const page =
        position.filter === filter ? Math.min(position.page, pages) : 1;
    const first = (page - 1) * PER_PAGE;

    return {
        items: all.slice(first, first + PER_PAGE),
        page,
        pages,
        first,
        total: all.length,
        open: (next) => setPosition({ page: next, filter }),
    };
}

/** Halaman pertama, terakhir, dan tetangga halaman yang dibuka. `0` berarti ada yang dilewati. */
function visiblePages(page: number, pages: number): number[] {
    const numbers = [...new Set([1, page - 1, page, page + 1, pages])].filter(
        (number) => number >= 1 && number <= pages,
    );

    return numbers.flatMap((number, index) =>
        number - (numbers[index - 1] ?? 0) > 1 ? [0, number] : [number],
    );
}

export function PaginationNav<T>({
    pagination,
}: {
    pagination: Pagination<T>;
}) {
    const { items, page, pages, first, total, open } = pagination;

    if (pages === 1) {
        return null;
    }

    return (
        <nav className="panel-pages" aria-label="Halaman">
            <button
                type="button"
                disabled={page === 1}
                onClick={() => open(page - 1)}
            >
                Sebelumnya
            </button>
            {visiblePages(page, pages).map((number, index) =>
                number === 0 ? (
                    <span key={`gap-${index}`}>…</span>
                ) : (
                    <button
                        key={number}
                        type="button"
                        aria-label={`Halaman ${number}`}
                        aria-current={number === page ? 'page' : undefined}
                        onClick={() => open(number)}
                    >
                        {number}
                    </button>
                ),
            )}
            <button
                type="button"
                disabled={page === pages}
                onClick={() => open(page + 1)}
            >
                Berikutnya
            </button>
            <p>
                {first + 1}–{first + items.length} dari {total}
            </p>
        </nav>
    );
}
