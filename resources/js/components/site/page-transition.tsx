import { router } from '@inertiajs/react';
import { useEffect, useLayoutEffect, useRef } from 'react';
import { Circles } from '@/components/site/circles';
import { useReducedMotion } from '@/hooks/use-reduced-motion';
import { clear, cover, uncover } from '@/lib/circles';

/** Ditinggalkan untuk halaman berikutnya, bila halamannya dimuat penuh. */
const COVERED = 'page-covered';

/** Halamannya mulai diganti sebelum lingkaran terakhir selesai. */
const LEAVE_AFTER = 660;

/** Selama tertutup lingkaran, gerak pembuka halaman barunya ditahan. Lihat page.css. */
function setCovered(isCovered: boolean): void {
    document.documentElement.toggleAttribute('data-covered', isCovered);
}

/** Tautan yang membuka halaman publik lain, bukan unduhan atau bagian halaman ini. */
function pageLink(event: MouseEvent): HTMLAnchorElement | null {
    const link =
        event.target instanceof Element
            ? event.target.closest<HTMLAnchorElement>('a[href]')
            : null;
    const opensElsewhere =
        event.button !== 0 ||
        event.ctrlKey ||
        event.metaKey ||
        event.shiftKey ||
        event.altKey;

    if (
        !link ||
        opensElsewhere ||
        link.target !== '' ||
        link.hasAttribute('download') ||
        link.origin !== location.origin ||
        !/^\/(id|en|ja)(\/|$)/.test(link.pathname) ||
        (link.hash !== '' && link.pathname === location.pathname)
    ) {
        return null;
    }

    return link;
}

/** Titik klik. Klik dari keyboard tidak punya titik, jadi dipakai tengah tautannya. */
function origin(event: MouseEvent, link: HTMLAnchorElement) {
    if (event.detail > 0) {
        return { x: event.clientX, y: event.clientY };
    }

    const { left, top, width, height } = link.getBoundingClientRect();

    return { x: left + width / 2, y: top + height / 2 };
}

/** Lingkaran warna yang menutup halaman lama dan membuka halaman baru. */
export function PageTransition() {
    const isStill = useReducedMotion();
    const layer = useRef<HTMLDivElement>(null);

    // Sebelum layar digambar, supaya halaman barunya tidak sempat terlihat.
    useLayoutEffect(() => {
        if (sessionStorage.getItem(COVERED) === null || !layer.current) {
            return;
        }

        sessionStorage.removeItem(COVERED);

        if (!isStill) {
            void uncover(layer.current);
        }
    }, [isStill]);

    useEffect(() => {
        const circles = layer.current;

        if (isStill || !circles) {
            return;
        }

        let isLeaving = false;

        const leave = (event: MouseEvent) => {
            const link = pageLink(event);

            if (!link) {
                return;
            }

            event.preventDefault();

            // Klik kedua selama lingkarannya membesar tidak memulai lagi dari awal.
            if (isLeaving) {
                return;
            }

            isLeaving = true;
            setCovered(true);

            const covered = cover(circles, origin(event, link), {
                duration: 800,
                delays: [50, 350, 550],
            });

            setTimeout(() => {
                // Bahasa lain dimuat penuh, lihat LocaleSwitcher.
                if (link.hreflang) {
                    sessionStorage.setItem(COVERED, '1');
                    location.assign(link.href);

                    return;
                }

                router.visit(link.href, {
                    onFinish: () => {
                        isLeaving = false;
                        void covered.then(() => {
                            setCovered(false);
                            void uncover(circles);
                        });
                    },
                });
            }, LEAVE_AFTER);
        };

        // Halaman yang diambil lagi dari ingatan browser masih tertutup lingkaran.
        const restore = (event: PageTransitionEvent) => {
            if (event.persisted) {
                isLeaving = false;
                sessionStorage.removeItem(COVERED);
                setCovered(false);
                clear(circles);
            }
        };

        // Lebih dulu dari Inertia, yang melewati klik yang sudah dicegah.
        document.addEventListener('click', leave, { capture: true });
        window.addEventListener('pageshow', restore);

        return () => {
            document.removeEventListener('click', leave, { capture: true });
            window.removeEventListener('pageshow', restore);
        };
    }, [isStill]);

    return <Circles ref={layer} />;
}
