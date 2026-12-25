import { ZoomIn } from 'lucide-react';
import { EntryImage } from '@/components/site/entry-image';
import type { StoredImage } from '@/types';

type Props = {
    photo: StoredImage;
    /** Dibacakan sebagai nama tombolnya. */
    label: string;
    isMain?: boolean;
    onClick: () => void;
};

/** Foto kecil yang membuka ukuran besarnya, lihat photo-viewer.tsx. */
export function PhotoButton({ photo, label, isMain, onClick }: Props) {
    return (
        <button
            type="button"
            className="photo-button"
            aria-label={label}
            aria-haspopup="dialog"
            onClick={onClick}
        >
            <EntryImage image={photo} isMain={isMain} />
            <ZoomIn aria-hidden="true" />
        </button>
    );
}
