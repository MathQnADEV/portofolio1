import { useSyncExternalStore } from 'react';

const QUERY = '(prefers-reduced-motion: reduce)';

function subscribe(onChange: () => void): () => void {
    const media = matchMedia(QUERY);
    media.addEventListener('change', onChange);

    return () => media.removeEventListener('change', onChange);
}

/** Pengunjung mematikan animasi di perangkatnya. */
export function useReducedMotion(): boolean {
    return useSyncExternalStore(
        subscribe,
        () => matchMedia(QUERY).matches,
        () => true,
    );
}
