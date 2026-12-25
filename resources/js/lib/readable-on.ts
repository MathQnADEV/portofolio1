/** Kecerahan sebuah warna `#rrggbb` menurut WCAG, 0 sampai 1. */
function luminance(color: string): number {
    const [red, green, blue] = [1, 3, 5].map((start) => {
        const value = parseInt(color.slice(start, start + 2), 16) / 255;

        return value <= 0.04045
            ? value / 12.92
            : ((value + 0.055) / 1.055) ** 2.4;
    });

    return 0.2126 * red + 0.7152 * green + 0.0722 * blue;
}

/** Warna tulisan yang paling terbaca di atas warna poster pilihan admin. */
export function readableOn(color: string): '#222222' | '#ffffff' {
    const background = luminance(color);
    const onDark = 1.05 / (background + 0.05);
    const onLight = (background + 0.05) / (luminance('#222222') + 0.05);

    return onLight >= onDark ? '#222222' : '#ffffff';
}
