import { ArrowLeft, ArrowRight } from 'lucide-react';
import { useEffect, useRef, useState, type PointerEvent } from 'react';
import { EntryImage } from '@/components/site/entry-image';
import { EntryLink } from '@/components/site/entry-link';
import { useTranslations } from '@/hooks/use-translations';
import type { HomeSection } from '@/types';

/** Jarak geser yang dianggap mengganti kartu, dalam piksel. */
const SWIPE = 80;

/** Di bawah jarak ini masih dianggap klik. */
const CLICK = 6;

/**
 * Melepas geseran di atas tautan tidak ikut membukanya. Didengarkan di `window`
 * supaya lebih dulu dari PageTransition, yang membuka tautan ke halaman lain.
 */
function ignoreNextClick(): void {
    const ignore = (event: MouseEvent) => {
        event.preventDefault();
        event.stopPropagation();
    };

    window.addEventListener('click', ignore, { capture: true, once: true });
    // Kliknya langsung menyusul lepasnya tombol, atau tidak ada sama sekali.
    setTimeout(() =>
        window.removeEventListener('click', ignore, { capture: true }),
    );
}

/** Satu kartu di depan, sisanya mengintip di belakang. */
export function CardStack({
    title,
    entries,
    isActive,
}: HomeSection & { isActive: boolean }) {
    const t = useTranslations();
    const [front, setFront] = useState(0);
    const [moved, setMoved] = useState(false);
    const drag = useRef({ x: 0, distance: 0, isOn: false });
    const count = entries.length;

    const go = (step: number) => {
        setMoved(true);
        setFront((current) => (current + step + count) % count);
    };

    // Tombol panah bekerja selama Bagian ini yang sedang dilihat, tanpa harus diklik dulu.
    useEffect(() => {
        if (!isActive || count < 2) {
            return;
        }

        const press = (event: KeyboardEvent) => {
            const step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];

            if (
                step === undefined ||
                event.ctrlKey ||
                event.metaKey ||
                event.altKey ||
                document.querySelector('dialog[open]')
            ) {
                return;
            }

            event.preventDefault();
            setMoved(true);
            setFront((current) => (current + step + count) % count);
        };

        window.addEventListener('keydown', press);

        return () => window.removeEventListener('keydown', press);
    }, [isActive, count]);

    const start = (event: PointerEvent<HTMLElement>) => {
        if (count > 1 && event.button === 0) {
            drag.current = { x: event.clientX, distance: 0, isOn: true };
        }
    };

    const move = (event: PointerEvent<HTMLElement>) => {
        if (!drag.current.isOn) {
            return;
        }

        const distance = event.clientX - drag.current.x;
        const card = event.currentTarget;
        drag.current.distance = distance;

        if (Math.abs(distance) > CLICK) {
            card.setPointerCapture(event.pointerId);
            card.dataset.dragging = 'true';
            card.style.transform = `translateX(${distance}px) rotate(${distance / 24}deg)`;
        }
    };

    const release = (event: PointerEvent<HTMLElement>) => {
        if (!drag.current.isOn) {
            return;
        }

        const { distance } = drag.current;
        const card = event.currentTarget;
        drag.current.isOn = false;
        delete card.dataset.dragging;
        card.style.transform = '';

        if (event.type !== 'pointerup') {
            return;
        }

        if (Math.abs(distance) > CLICK) {
            ignoreNextClick();
        }

        if (Math.abs(distance) > SWIPE) {
            go(distance < 0 ? 1 : -1);
        }
    };

    return (
        <div
            role="group"
            aria-roledescription="carousel"
            aria-label={title}
            className="cards"
            data-reveal="grow"
        >
            <ol className="cards__stack">
                {entries.map(
                    ({ key, title, text, detail, image, url }, index) => {
                        const order = (index - front + count) % count;

                        return (
                            <li
                                key={key}
                                className="card"
                                data-order={Math.min(order, 3)}
                                inert={order !== 0}
                                onPointerDown={start}
                                onPointerMove={move}
                                onPointerUp={release}
                                onPointerCancel={release}
                            >
                                {image ? (
                                    <EntryImage image={image} />
                                ) : (
                                    <p
                                        className="card__text"
                                        aria-hidden="true"
                                    >
                                        {text ?? title}
                                    </p>
                                )}
                                <div className="card__body">
                                    <span className="card__number">
                                        #{index + 1}
                                    </span>
                                    <div>
                                        <h3>
                                            <EntryLink url={url}>
                                                {title}
                                            </EntryLink>
                                        </h3>
                                        <p>{text ?? detail}</p>
                                        {text && detail && (
                                            <small>{detail}</small>
                                        )}
                                    </div>
                                </div>
                            </li>
                        );
                    },
                )}
            </ol>
            {count > 1 && (
                <div className="cards__buttons">
                    <button
                        type="button"
                        aria-label={t('cards.previous')}
                        onClick={() => go(-1)}
                    >
                        <ArrowLeft aria-hidden="true" />
                    </button>
                    <span aria-hidden="true">
                        {front + 1} / {count}
                    </span>
                    <button
                        type="button"
                        aria-label={t('cards.next')}
                        onClick={() => go(1)}
                    >
                        <ArrowRight aria-hidden="true" />
                    </button>
                </div>
            )}
            <p role="status" className="sr-only">
                {moved &&
                    `${t('cards.position', { current: front + 1, total: count })}: ${entries[front].title ?? ''}`}
            </p>
        </div>
    );
}
