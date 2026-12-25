import { useId } from 'react';

/** Huruf yang muat di satu lingkaran tanpa terlalu renggang. */
const ROOM = 28;

/** Tulisan yang melingkar, diulang sampai lingkarannya penuh. */
export function CircularText({ text }: { text: string }) {
    const id = useId();
    const piece = `${text} ★ `;
    const times = Math.max(1, Math.round(ROOM / piece.length));

    return (
        <svg viewBox="0 0 120 120" aria-hidden="true" className="circular-text">
            <path
                id={id}
                fill="none"
                d="M60 60m-42 0a42 42 0 1 1 84 0a42 42 0 1 1-84 0"
            />
            <text textLength="258">
                <textPath href={`#${id}`}>{piece.repeat(times)}</textPath>
            </text>
        </svg>
    );
}
