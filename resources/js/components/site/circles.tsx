import type { Ref } from 'react';

/** Lapisan tiga lingkaran warna. Digerakkan lewat lib/circles.ts. */
export function Circles({ ref }: { ref: Ref<HTMLDivElement> }) {
    return (
        // Sebagai popover, lapisan ini bisa tampil di atas menu yang terbuka.
        <div ref={ref} className="circles" popover="manual" aria-hidden="true">
            <i />
            <i />
            <i />
        </div>
    );
}
