import { useEffect, useRef } from 'react';
import { useReducedMotion } from '@/hooks/use-reduced-motion';

/** Bagian jarak yang ditempuh lingkaran luar di tiap bingkai layar. */
const FOLLOW = 0.18;

/**
 * Titik dan lingkaran yang mengikuti tetikus. Kursor aslinya tetap ada, dan di
 * layar sentuh keduanya tidak pernah muncul.
 */
export function Cursor() {
    const isStill = useReducedMotion();
    const root = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const cursor = root.current;

        if (
            isStill ||
            !cursor ||
            !matchMedia('(hover: hover) and (pointer: fine)').matches
        ) {
            return;
        }

        const [dot, ring] = cursor.children as unknown as HTMLElement[];
        const target = { x: 0, y: 0 };
        const current = { x: 0, y: 0 };
        let frame = 0;

        const place = (element: HTMLElement, { x, y }: typeof target) => {
            element.style.transform = `translate(${x}px, ${y}px)`;
        };

        const follow = () => {
            current.x += (target.x - current.x) * FOLLOW;
            current.y += (target.y - current.y) * FOLLOW;
            place(ring, current);

            const isClose =
                Math.hypot(target.x - current.x, target.y - current.y) < 0.2;
            frame = isClose ? 0 : requestAnimationFrame(follow);
        };

        const move = (event: PointerEvent) => {
            if (event.pointerType !== 'mouse') {
                return;
            }

            target.x = event.clientX;
            target.y = event.clientY;

            if (cursor.dataset.state === undefined) {
                Object.assign(current, target);
            }

            cursor.dataset.state =
                event.target instanceof Element &&
                event.target.closest('a, button')
                    ? 'link'
                    : 'idle';
            place(dot, target);
            frame ||= requestAnimationFrame(follow);
        };

        const hide = () => {
            delete cursor.dataset.state;
        };

        window.addEventListener('pointermove', move, { passive: true });
        document.documentElement.addEventListener('pointerleave', hide);

        return () => {
            cancelAnimationFrame(frame);
            hide();
            window.removeEventListener('pointermove', move);
            document.documentElement.removeEventListener('pointerleave', hide);
        };
    }, [isStill]);

    return (
        <div ref={root} className="cursor" aria-hidden="true">
            <i />
            <i />
        </div>
    );
}
