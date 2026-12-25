import { useEffect, useState, type RefObject } from 'react';

/** Unsur ini sudah tergulir habis ke atas layar. */
export function useIsPast(target: RefObject<HTMLElement | null>): boolean {
    const [isPast, setIsPast] = useState(false);

    useEffect(() => {
        const observer = new IntersectionObserver(([entry]) => {
            setIsPast(
                !entry.isIntersecting && entry.boundingClientRect.top < 0,
            );
        });

        if (target.current) {
            observer.observe(target.current);
        }

        return () => observer.disconnect();
    }, [target]);

    return isPast;
}
