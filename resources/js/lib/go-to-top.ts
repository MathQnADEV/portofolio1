const wait = (milliseconds: number) =>
    new Promise((resolve) => setTimeout(resolve, milliseconds));

/**
 * Kembali ke layar pertama di balik tirai bergambar Dunia, supaya putarannya
 * tidak terlihat mundur. Tanpa tirai, halamannya langsung berpindah.
 */
export async function goToTop(curtain: HTMLElement | null): Promise<void> {
    if (curtain) {
        await curtain.animate([{ opacity: 0 }, { opacity: 1 }], {
            duration: 400,
            fill: 'forwards',
        }).finished;
    }

    scrollTo({ top: 0, behavior: 'instant' });
    // Tombolnya sudah berganti, jadi fokus dipindah ke tempat yang sekarang dilihat.
    document.getElementById('top')?.focus({ preventScroll: true });

    if (curtain) {
        // Dunia di baliknya menyelesaikan putarannya dulu.
        await wait(700);
        await curtain.animate([{ opacity: 1 }, { opacity: 0 }], {
            duration: 500,
            fill: 'forwards',
        }).finished;
        curtain.getAnimations().forEach((animation) => animation.cancel());
    }
}
