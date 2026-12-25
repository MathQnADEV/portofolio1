import { router } from '@inertiajs/react';
import { useEffect, useId, useRef, type ReactNode } from 'react';

type Props = {
    /** Tulisan tombol yang membuka dialog. */
    action: string;
    /** Nama lengkap tombol itu, bila tulisannya sama dengan tombol lain di layar. */
    label?: string;
    /** Pertanyaan yang menyebut apa yang akan terjadi. */
    title: string;
    text: string;
    /** Tombol yang menjalankan tindakannya. */
    children: ReactNode;
};

/** Meminta kepastian sebelum tindakan yang sulit dibatalkan. */
export function ConfirmDialog({ action, label, title, text, children }: Props) {
    const dialog = useRef<HTMLDialogElement>(null);
    const cancel = useRef<HTMLButtonElement>(null);
    const titleId = useId();

    // Tindakannya bisa ditolak server. Dialog ditutup supaya pesannya terbaca.
    useEffect(() => router.on('finish', () => dialog.current?.close()), []);

    /** Fokus awal di Batal, supaya Enter yang tidak sengaja tidak menjalankan tindakannya. */
    function open(): void {
        dialog.current?.showModal();
        cancel.current?.focus();
    }

    return (
        <>
            <button
                type="button"
                className="panel-button is-bahaya"
                aria-label={label}
                onClick={open}
            >
                {action}
            </button>
            <dialog
                ref={dialog}
                className="panel-dialog"
                aria-labelledby={titleId}
            >
                <h2 id={titleId}>{title}</h2>
                <p>{text}</p>
                <div className="panel-actions">
                    {children}
                    <form method="dialog">
                        <button ref={cancel} className="panel-button">
                            Batal
                        </button>
                    </form>
                </div>
            </dialog>
        </>
    );
}
