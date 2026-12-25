import type { StoredImage } from '@/types';

type Props = { image: StoredImage; className?: string };

/** Hiasan di samping judulnya, jadi tidak dibacakan. */
export function EntryImage({ image, className }: Props) {
    return (
        <img
            src={image.url}
            alt=""
            width={image.width ?? undefined}
            height={image.height ?? undefined}
            loading="lazy"
            draggable={false}
            className={className}
        />
    );
}
