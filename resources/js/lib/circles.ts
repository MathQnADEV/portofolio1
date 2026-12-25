/**
 * Tiga lingkaran warna untuk layar pembuka dan pindah halaman.
 *
 * `layer` berisi tiga unsur dari yang paling bawah: warna utama, warna kedua,
 * lalu krem. Yang dianimasikan hanya ukurannya.
 */

type Point = { x: number; y: number };

const GROW = 'cubic-bezier(.54, .32, .46, 1.03)';

export function centre(): Point {
    return { x: innerWidth / 2, y: innerHeight / 2 };
}

/** Membesar dari satu titik sampai menutup layar. */
export async function cover(
    layer: HTMLElement,
    { x, y }: Point,
    { duration, delays }: { duration: number; delays: number[] },
): Promise<void> {
    place(layer, { x, y });

    await Promise.all(
        [...layer.children].map(
            (circle, index) =>
                circle.animate(
                    [{ transform: 'scale(0)' }, { transform: 'scale(1)' }],
                    {
                        duration,
                        delay: delays[index],
                        easing: GROW,
                        fill: 'both',
                    },
                ).finished,
        ),
    );
}

/** Mengecil ke tengah layar, dari krem yang paling atas. */
export async function uncover(layer: HTMLElement): Promise<void> {
    place(layer, centre());

    const circles = [...layer.children].reverse();

    await Promise.all(
        circles.map(
            (circle, index) =>
                circle.animate(
                    [{ transform: 'scale(1)' }, { transform: 'scale(0)' }],
                    {
                        duration: 340,
                        delay: index * 80,
                        easing: GROW,
                        fill: 'both',
                    },
                ).finished,
        ),
    );

    clear(layer);
}

/** Mengembalikan lapisan ke keadaan tidak terlihat. */
export function clear(layer: HTMLElement): void {
    for (const circle of layer.children) {
        circle.getAnimations().forEach((animation) => animation.cancel());
    }

    if (layer.matches(':popover-open')) {
        layer.hidePopover();
    }
}

/** Lingkarannya harus sampai ke sudut layar yang paling jauh. */
function place(layer: HTMLElement, { x, y }: Point): void {
    const radius = Math.hypot(
        Math.max(x, innerWidth - x),
        Math.max(y, innerHeight - y),
    );

    layer.style.setProperty('--x', `${x}px`);
    layer.style.setProperty('--y', `${y}px`);
    layer.style.setProperty('--radius', `${Math.ceil(radius)}px`);

    if (!layer.matches(':popover-open')) {
        layer.showPopover();
    }
}
