import { useEffect, useRef, useState } from 'react';
import { Logo } from '@/components/logo';
import { Circles } from '@/components/site/circles';
import { useReducedMotion } from '@/hooks/use-reduced-motion';
import { centre, cover } from '@/lib/circles';

const SEEN = 'opening-seen';

/** Logonya sempat terlihat, walau gambarnya sudah siap. */
const SHORTEST_WAIT = 900;

/** Sesudah ini halamannya dibuka, walau gambarnya belum siap. */
const LONGEST_WAIT = 2500;

/** Batas pasti di perangkat yang lambat, supaya tidak pernah lebih dari 5 detik. */
const DEADLINE = 4700;

function isFirstVisit(): boolean {
    try {
        return localStorage.getItem(SEEN) === null;
    } catch {
        // Penyimpanan diblokir, jadi tidak mungkin tahu. Lebih baik tidak mengganggu.
        return false;
    }
}

const wait = (milliseconds: number) =>
    new Promise((resolve) => setTimeout(resolve, milliseconds));

/** Gambar yang ditandai `data-awaited` sudah bisa digambar tanpa berkedip. */
function imagesReady(): Promise<unknown> {
    return Promise.all(
        [...document.querySelectorAll<HTMLImageElement>('img[data-awaited]')]
            // Yang tidak dipakai di ukuran layar ini tidak akan pernah selesai diunduh.
            .filter((image) => image.checkVisibility())
            .map((image) => image.decode().catch(() => null)),
    );
}

/** Layar pembuka, hanya pada kunjungan pertama. */
export function Opening() {
    const isStill = useReducedMotion();
    const [isShown, setIsShown] = useState(isFirstVisit);
    const [isLeaving, setIsLeaving] = useState(false);
    const circles = useRef<HTMLDivElement>(null);

    useEffect(() => {
        if (!isShown || isStill) {
            return;
        }

        let isCancelled = false;
        const deadline = setTimeout(() => setIsShown(false), DEADLINE);

        const play = async () => {
            await Promise.all([
                wait(SHORTEST_WAIT),
                Promise.race([imagesReady(), wait(LONGEST_WAIT)]),
            ]);

            if (isCancelled || !circles.current) {
                return;
            }

            // Dicatat di sini, supaya tidak terulang walau halamannya keburu ditutup.
            localStorage.setItem(SEEN, '1');

            await cover(circles.current, centre(), {
                duration: 500,
                delays: [200, 500, 700],
            });

            if (!isCancelled) {
                setIsLeaving(true);
            }
        };

        // Gagal di tengah jalan tidak boleh menahan halamannya.
        play().catch(() => setIsShown(false));

        return () => {
            isCancelled = true;
            clearTimeout(deadline);
        };
    }, [isShown, isStill]);

    if (!isShown || isStill) {
        return null;
    }

    return (
        <div
            className="opening"
            data-leaving={isLeaving}
            aria-hidden="true"
            onTransitionEnd={() => setIsShown(false)}
        >
            <Logo className="opening__logo" />
            <Circles ref={circles} />
        </div>
    );
}
