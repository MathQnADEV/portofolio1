import { ArrowLeft, ArrowRight } from 'lucide-react';
import { useEffect, useRef, type KeyboardEvent } from 'react';
import { useTranslations } from '@/hooks/use-translations';
import type { StoredImage } from '@/types';

type Props = {
    photos: StoredImage[];
    /** Nama yang fotonya sedang dilihat. */
    name: string;
    /** Urutan foto yang terbuka, atau null bila tertutup. */
    viewed: number | null;
    onView: (index: number | null) => void;
};

/**
 * Foto memenuhi layar. Tombol Esc, fokus yang tertahan di dalam, dan fokus yang
 * kembali ke foto asalnya diurus `<dialog>`.
 */
export function PhotoViewer({ photos, name, viewed, onView }: Props) {
    const t = useTranslations();
    const dialog = useRef<HTMLDialogElement>(null);
    const isOpen = viewed !== null;
    const count = photos.length;

    useEffect(() => {
        if (isOpen) {
            dialog.current?.showModal();
        }
    }, [isOpen]);

    if (viewed === null) {
        return null;
    }

    const photo = photos[viewed];
    const position = t('photos.position', {
        current: viewed + 1,
        total: count,
    });
    const go = (step: number) => onView((viewed + step + count) % count);
    const close = () => dialog.current?.close();

    const follow = (event: KeyboardEvent) => {
        const step = { ArrowLeft: -1, ArrowRight: 1 }[event.key];

        if (step && count > 1) {
            event.preventDefault();
            go(step);
        }
    };

    return (
        <dialog
            ref={dialog}
            className="viewer"
            aria-label={name}
            onClose={() => onView(null)}
            onKeyDown={follow}
            // Di luar foto dan tombolnya juga menutup.
            onClick={({ target }) =>
                target instanceof Element &&
                !target.closest('img, button') &&
                close()
            }
        >
            <img
                key={photo.url}
                src={photo.url}
                alt={`${name}: ${position}`}
                width={photo.width ?? undefined}
                height={photo.height ?? undefined}
            />
            <button
                type="button"
                className="menu-button is-close"
                aria-label={t('photos.close')}
                onClick={close}
            >
                <i />
                <i />
            </button>
            {count > 1 && (
                <div className="viewer__steps">
                    <button
                        type="button"
                        aria-label={t('photos.previous')}
                        onClick={() => go(-1)}
                    >
                        <ArrowLeft aria-hidden="true" />
                    </button>
                    <span aria-hidden="true">
                        {viewed + 1} / {count}
                    </span>
                    <button
                        type="button"
                        aria-label={t('photos.next')}
                        onClick={() => go(1)}
                    >
                        <ArrowRight aria-hidden="true" />
                    </button>
                </div>
            )}
            <p role="status" className="sr-only">
                {position}
            </p>
        </dialog>
    );
}
