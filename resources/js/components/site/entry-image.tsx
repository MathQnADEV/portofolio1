import type { StoredImage } from '@/types';

type Props = {
    image: StoredImage;
    /** Langsung terlihat saat halamannya dibuka, jadi tidak ditunda. */
    isMain?: boolean;
    className?: string;
};

/** Hiasan di samping judulnya, jadi tidak dibacakan. */
export function EntryImage({ image, isMain = false, className }: Props) {
    return (
        <img
            src={image.url}
            alt=""
            width={image.width ?? undefined}
            height={image.height ?? undefined}
            loading={isMain ? 'eager' : 'lazy'}
            fetchPriority={isMain ? 'high' : 'auto'}
            draggable={false}
            className={className}
        />
    );
}
