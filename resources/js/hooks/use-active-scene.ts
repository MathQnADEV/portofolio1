import { useEffect, useState, type RefObject } from 'react';

/**
 * Nomor layar yang sedang dilihat, dari unsur `[data-scene]` di dalam `root`.
 * Nol berarti layar pertama.
 */
export function useActiveScene(root: RefObject<HTMLElement | null>): number {
    const [active, setActive] = useState(0);

    useEffect(() => {
        const scenes = [
            ...(root.current?.querySelectorAll('[data-scene]') ?? []),
        ];
        const observer = new IntersectionObserver(
            (entries) => {
                for (const { isIntersecting, target } of entries) {
                    if (isIntersecting) {
                        setActive(scenes.indexOf(target));
                    }
                }
            },
            // Tinggal satu garis di tengah layar, jadi hanya satu yang kena.
            { rootMargin: '-50% 0px' },
        );

        scenes.forEach((scene) => observer.observe(scene));

        return () => observer.disconnect();
    }, [root]);

    return active;
}
