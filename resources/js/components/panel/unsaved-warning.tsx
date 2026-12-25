import { router } from '@inertiajs/react';
import { useEffect } from 'react';

/** Menahan perpindahan halaman selama ada isian yang belum disimpan. */
export function UnsavedWarning({ active }: { active: boolean }) {
    useEffect(() => {
        if (!active) {
            return;
        }

        const onUnload = (event: BeforeUnloadEvent) => event.preventDefault();
        const removeListener = router.on('before', ({ detail: { visit } }) => {
            // Menyimpan, mengunggah foto, dan mengganti status tetap boleh.
            if (visit.method !== 'get' || visit.async) {
                return true;
            }

            return window.confirm(
                'Perubahanmu belum disimpan. Tinggalkan halaman ini?',
            );
        });

        window.addEventListener('beforeunload', onUnload);

        return () => {
            removeListener();
            window.removeEventListener('beforeunload', onUnload);
        };
    }, [active]);

    return null;
}
