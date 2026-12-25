import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Lenis from 'lenis';

/** Kelambatan gerak mengejar gulir, dalam detik. */
const LAG = 0.5;

/** Lima suasana dalam satu lingkaran. */
const TURN = 72;

/** Mulai lebar ini pita poster bergeser ke samping. Sama dengan home-parts.css. */
const WIDE = '(min-width: 769px)';

/**
 * Menggerakkan halaman depan mengikuti gulir. Angkanya ada di docs/gaya-situs.md
 * bagian 5 dan 7, dan yang berubah hanya posisi, ukuran, dan transparansi.
 *
 * Modul ini dimuat terpisah, supaya pengunjung yang mematikan animasi tidak
 * mengunduhnya.
 *
 * @returns Fungsi untuk menghentikan dan mengembalikan semuanya.
 */
export function startHomeMotion(root: HTMLElement): () => void {
    gsap.registerPlugin(ScrollTrigger);

    const scenes = [...root.querySelectorAll<HTMLElement>('[data-scene]')];
    const lenis = new Lenis({ anchors: true, autoRaf: false });
    const tick = (seconds: number) => lenis.raf(seconds * 1000);

    lenis.on('scroll', () => ScrollTrigger.update());
    gsap.ticker.add(tick);
    gsap.ticker.lagSmoothing(0);
    root.classList.add('is-moving');

    // Pita poster menentukan tinggi halaman, jadi dipasang sebelum yang lain diukur.
    const strips = moveStrips(scenes);
    const context = gsap.context(() => {
        moveFirstScreen(root, scenes);
        turnWorld(root, scenes);
        moveFigures(scenes);
    });
    const reveals = revealContent(root);

    // Font yang baru selesai dimuat bisa mengubah tinggi isi.
    void document.fonts.ready.then(() => ScrollTrigger.refresh());

    return () => {
        reveals.disconnect();
        context.revert();
        strips.revert();
        gsap.ticker.remove(tick);
        lenis.destroy();
        root.classList.remove('is-moving');
    };
}

function part(root: HTMLElement, name: string): HTMLElement | null {
    return root.querySelector<HTMLElement>(`[data-motion="${name}"]`);
}

/** Selama sebuah layar habis. `from` dan `to`: sisa tingginya, dalam persen tinggi layar. */
function during(trigger: HTMLElement, from: number, to: number) {
    return { trigger, start: `bottom ${from}%`, end: `bottom ${to}%` };
}

/** Memanggil `onProgress` dengan 0 sampai 1 selama sebuah layar habis. */
function follow(
    trigger: HTMLElement,
    from: number,
    to: number,
    onProgress: (progress: number) => void,
): void {
    const report = ({ progress }: ScrollTrigger) => onProgress(progress);

    ScrollTrigger.create({
        ...during(trigger, from, to),
        onUpdate: report,
        onRefresh: report,
    });
}

/** Foto dan tulisan layar pertama memudar. */
function moveFirstScreen(root: HTMLElement, [first]: HTMLElement[]): void {
    const intro = part(root, 'intro');

    gsap.to(part(root, 'photo'), {
        opacity: 0,
        ease: 'none',
        scrollTrigger: { ...during(first, 83.5, 60), scrub: LAG },
    });
    gsap.to(intro, {
        y: () => innerHeight / -2,
        opacity: 0,
        ease: 'none',
        scrollTrigger: {
            ...during(first, 88.5, 65),
            scrub: LAG,
            invalidateOnRefresh: true,
            // Yang sudah memudar tidak boleh lagi menerima fokus.
            onToggle: ({ progress }) =>
                intro?.toggleAttribute('inert', progress === 1),
            onKill: () => intro?.removeAttribute('inert'),
        },
    });
}

/**
 * Dunia berputar di setiap pergantian layar, membesar sesudah layar pertama,
 * dan mengecil lagi di penutup.
 *
 * Tiap gerak dijumlahkan dulu lalu dikejar satu kali, supaya lompatan jauh pun mulus.
 */
function turnWorld(root: HTMLElement, scenes: HTMLElement[]): void {
    const world = part(root, 'world');
    const zoom = part(root, 'zoom');

    if (!world || !zoom) {
        return;
    }

    const settings = { duration: LAG, ease: 'power2.out' };
    const turnTo = gsap.quickTo(world, 'rotation', settings);
    const widenTo = gsap.quickTo(zoom, 'scaleX', settings);
    const heightenTo = gsap.quickTo(zoom, 'scaleY', settings);
    const turned = scenes.map(() => 0);
    const size = { grown: 0, shrunk: 0 };

    const resize = () => {
        const scale = 1 + size.grown - size.shrunk;
        widenTo(scale);
        heightenTo(scale);
    };

    scenes.forEach((scene, index) => {
        follow(scene, 75, 25, (progress) => {
            turned[index] = progress;
            turnTo(-TURN * turned.reduce((sum, value) => sum + value, 0));
        });
    });

    // Dua layar berarti hanya ada layar pertama dan penutup, jadi tidak ada yang dibesarkan.
    if (scenes.length > 2) {
        follow(scenes[0], 87.5, 50, (progress) => {
            size.grown = progress;
            resize();
        });
        follow(scenes[scenes.length - 2], 75, 25, (progress) => {
            size.shrunk = progress;
            resize();
        });
    }
}

/** Tokoh masuk dari samping sebelum Bagiannya mulai, dan keluar sebelum Bagiannya habis. */
function moveFigures(scenes: HTMLElement[]): void {
    scenes.forEach((scene, index) => {
        const figure = part(scene, 'figure');

        if (!figure) {
            return;
        }

        const side = getComputedStyle(figure).getPropertyValue('--side') || '1';
        const settings = { duration: LAG, ease: 'power2.out' };
        const slideTo = gsap.quickTo(figure, 'xPercent', settings);
        const fadeTo = gsap.quickTo(figure, 'opacity', settings);
        const shown = { entered: 0, left: 0 };

        const place = () => {
            const away = (1 - shown.entered) * 30 + shown.left * 18;
            slideTo(Number(side) * away);
            fadeTo(shown.entered * (1 - shown.left));
        };

        gsap.set(figure, { opacity: 0 });
        follow(scenes[index - 1], 60, 20, (progress) => {
            shown.entered = progress;
            place();
        });
        follow(scene, 80, 40, (progress) => {
            shown.left = progress;
            place();
        });
    });
}

/** Pita poster bergeser ke samping selama Bagiannya digulir. */
function moveStrips(scenes: HTMLElement[]): gsap.MatchMedia {
    const media = gsap.matchMedia();

    media.add(WIDE, () => {
        const undo = scenes.flatMap((scene) => {
            const track = part(scene, 'track');

            return track ? [moveStrip(scene, track)] : [];
        });

        return () => undo.forEach((stop) => stop());
    });

    return media;
}

function moveStrip(scene: HTMLElement, track: HTMLElement): () => void {
    const distance = () => Math.max(0, track.scrollWidth - innerWidth);
    // Bagiannya setinggi jarak gesernya, supaya satu piksel gulir sama dengan satu piksel geser.
    const measure = () =>
        scene.style.setProperty('--travel', `${distance()}px`);

    // Poster di luar layar yang mendapat fokus keyboard dibawa masuk.
    const show = ({ target }: FocusEvent) => {
        const column = target instanceof Element ? target.closest('li') : null;

        if (
            column?.matches(':focus-within') &&
            column.querySelector(':focus-visible')
        ) {
            const wanted =
                column.offsetLeft - (innerWidth - column.offsetWidth) / 2;

            scrollTo({
                top: scene.offsetTop + gsap.utils.clamp(0, distance(), wanted),
                behavior: 'instant',
            });
        }
    };

    measure();
    ScrollTrigger.addEventListener('refreshInit', measure);
    track.addEventListener('focusin', show);
    gsap.to(track, {
        x: () => -distance(),
        ease: 'none',
        scrollTrigger: {
            trigger: scene,
            start: 'top top',
            end: 'bottom bottom',
            scrub: true,
            invalidateOnRefresh: true,
        },
    });

    return () => {
        ScrollTrigger.removeEventListener('refreshInit', measure);
        track.removeEventListener('focusin', show);
        scene.style.removeProperty('--travel');
    };
}

/** Isi muncul sekali, saat masuk ke layar. Tampilannya diatur home-parts.css. */
function revealContent(root: HTMLElement): IntersectionObserver {
    const observer = new IntersectionObserver(
        (entries) => {
            for (const { isIntersecting, target } of entries) {
                if (isIntersecting) {
                    target.setAttribute('data-seen', '');
                    observer.unobserve(target);
                }
            }
        },
        { rootMargin: '0px 0px -15%' },
    );

    root.querySelectorAll('[data-reveal]').forEach((element) => {
        observer.observe(element);
    });

    return observer;
}
