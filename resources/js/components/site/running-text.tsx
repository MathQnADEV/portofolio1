import type { CSSProperties } from 'react';

/** Huruf yang cukup untuk menutup layar selebar 2.560 piksel. */
const ENOUGH = 56;

/**
 * Pita berisi tulisan besar yang berjalan. Isinya sudah tertulis di tempat lain,
 * jadi tidak dibacakan.
 *
 * Semua huruf JetBrains Mono sama lebarnya, jadi kecepatannya cukup dihitung
 * dari jumlah hurufnya.
 */
export function RunningText({ text }: { text: string }) {
    const piece = `${text}\u00a0\u00a0`;
    const times = Math.ceil(ENOUGH / piece.length);
    const half = piece.repeat(times);

    return (
        <div
            className="running-text"
            style={{ '--letters': half.length } as CSSProperties}
            aria-hidden="true"
        >
            <p>
                <span>{half}</span>
                <span>{half}</span>
            </p>
        </div>
    );
}
