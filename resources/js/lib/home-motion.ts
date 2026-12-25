import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

/** Kelambatan Dunia mengejar gulir, dalam detik. */
const LAG = 0.5;

/** Lima suasana dalam satu lingkaran. */
const TURN = 72;

/**
 * Menggerakkan halaman depan mengikuti gulir. Angkanya ada di docs/gaya-situs.md
 * bagian 5, dan yang berubah hanya posisi, ukuran, dan transparansi.
 *
 * Modul ini dimuat terpisah, supaya pengunjung yang mematikan animasi tidak
 * mengunduhnya.
 *
 * @returns Fungsi untuk menghentikan dan mengembalikan semuanya.
 */
export function startHomeMotion(root: HTMLElement): () => void {
    gsap.registerPlugin(ScrollTrigger);

    const part = (name: string) =>
        root.querySelector<HTMLElement>(`[data-motion="${name}"]`);
    const scenes = [...root.querySelectorAll<HTMLElement>('[data-scene]')];
    const intro = part('intro');

    const lenis = new Lenis({ anchors: true, autoRaf: false });
    const tick = (seconds: number) => lenis.raf(seconds * 1000);

    lenis.on('scroll', () => ScrollTrigger.update());
    gsap.ticker.add(tick);
    gsap.ticker.lagSmoothing(0);
    root.classList.add('is-moving');

    const context = gsap.context(() => {
        // `from` dan `to`: sisa tinggi layar sebelum layar itu habis, dalam persen.
        const while_ = (trigger: HTMLElement, from: number, to: number) => ({
            trigger,
            start: `bottom ${from}%`,
            end: `bottom ${to}%`,
        });

        gsap.fromTo(
            part('zoom'),
            { scale: 1 },
            {
                scale: 2,
                ease: 'none',
                scrollTrigger: { ...while_(scenes[0], 87.5, 50), scrub: LAG },
            },
        );
        gsap.to(part('photo'), {
            opacity: 0,
            ease: 'none',
            scrollTrigger: { ...while_(scenes[0], 83.5, 60), scrub: LAG },
        });
        gsap.to(intro, {
            y: () => innerHeight / -2,
            opacity: 0,
            ease: 'none',
            scrollTrigger: {
                ...while_(scenes[0], 88.5, 65),
                scrub: LAG,
                invalidateOnRefresh: true,
                // Yang sudah memudar tidak boleh lagi menerima fokus.
                onToggle: ({ progress }) =>
                    intro?.toggleAttribute('inert', progress === 1),
            },
        });

        // Satu gerakan untuk semua Bagian, supaya lompatan jauh pun berputar mulus.
        const turned = scenes.map(() => 0);
        const turnTo = gsap.quickTo(part('world'), 'rotation', {
            duration: LAG,
            ease: 'power2.out',
        });

        scenes.forEach((scene, index) => {
            const follow = ({ progress }: ScrollTrigger) => {
                turned[index] = progress;
                turnTo(-TURN * turned.reduce((sum, value) => sum + value, 0));
            };

            ScrollTrigger.create({
                ...while_(scene, 75, 25),
                onUpdate: follow,
                onRefresh: follow,
            });
        });
    });

    return () => {
        context.revert();
        gsap.ticker.remove(tick);
        lenis.destroy();
        intro?.removeAttribute('inert');
        root.classList.remove('is-moving');
    };
}
