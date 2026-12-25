import { router } from '@inertiajs/react';
import { useState } from 'react';

/** Mengunggah file di luar formulir, dengan persentase dan pesan galatnya. */
export function useUpload(url: string) {
    /** `null` berarti tidak sedang mengunggah. */
    const [progress, setProgress] = useState<number | null>(null);
    const [errors, setErrors] = useState<string[]>([]);

    const upload = (data: Record<string, File | File[]>) => {
        router.post(url, data, {
            preserveScroll: true,
            onStart: () => {
                setErrors([]);
                setProgress(0);
            },
            onProgress: (event) => setProgress(event?.percentage ?? 0),
            onError: (messages) =>
                setErrors([...new Set(Object.values(messages))]),
            onHttpException: () => {
                setErrors([
                    'Server menolak unggahan ini. Coba unggah satu per satu, atau perkecil gambarnya.',
                ]);

                return false;
            },
            onFinish: () => setProgress(null),
        });
    };

    return { progress, errors, upload };
}

/** Judul kotak unggah selama filenya dikirim dan diolah. */
export function uploadTitle(progress: number | null, idle: string): string {
    if (progress === null) {
        return idle;
    }

    return progress < 100
        ? `Mengunggah ${Math.round(progress)}%`
        : 'Mengecilkan gambar…';
}
