import { Form, router } from '@inertiajs/react';
import { useId, useState, type ChangeEvent } from 'react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { MoveButtons } from '@/components/panel/move-buttons';
import { saveOrder } from '@/lib/save-order';
import { destroy, reorder, store } from '@/routes/projects/photos';
import type { ProjectPhoto } from '@/types';

type Props = { projectId: number; photos: ProjectPhoto[] };

/** Unggah, urutkan, dan hapus foto. Tiap tindakan langsung tersimpan. */
export function ProjectPhotos({ projectId, photos }: Props) {
    return (
        <>
            {photos.length > 0 && (
                <ul className="panel-photos">
                    {photos.map((photo, index) => (
                        <li key={photo.id}>
                            <img
                                src={photo.url}
                                alt={`Foto ${index + 1}`}
                                width={photo.width}
                                height={photo.height}
                                loading="lazy"
                            />
                            <div>
                                <b>
                                    {index === 0
                                        ? 'Sampul'
                                        : `Foto ${index + 1}`}
                                </b>
                                <MoveButtons
                                    name={`foto ${index + 1}`}
                                    direction="horizontal"
                                    index={index}
                                    count={photos.length}
                                    onMove={(to) =>
                                        saveOrder({
                                            prop: 'photos',
                                            items: photos,
                                            from: index,
                                            to,
                                            url: reorder.url(projectId),
                                        })
                                    }
                                />
                                <ConfirmDialog
                                    action="Hapus"
                                    label={`Hapus foto ${index + 1}`}
                                    title={`Hapus foto ${index + 1}?`}
                                    text="Foto ini hilang selamanya. Untuk memakainya lagi, kamu harus mengunggahnya ulang."
                                >
                                    <Form
                                        {...destroy.form({
                                            project: projectId,
                                            photo: photo.id,
                                        })}
                                        options={{ preserveScroll: true }}
                                    >
                                        {({ processing }) => (
                                            <button
                                                className="panel-button is-bahaya"
                                                disabled={processing}
                                            >
                                                Hapus foto
                                            </button>
                                        )}
                                    </Form>
                                </ConfirmDialog>
                            </div>
                        </li>
                    ))}
                </ul>
            )}
            <PhotoUpload projectId={projectId} />
        </>
    );
}

function PhotoUpload({ projectId }: { projectId: number }) {
    const id = useId();
    const [progress, setProgress] = useState<number | null>(null);
    const [messages, setMessages] = useState<string[]>([]);

    const upload = (event: ChangeEvent<HTMLInputElement>) => {
        const photos = [...(event.target.files ?? [])];
        // Dikosongkan supaya file yang sama bisa dipilih lagi setelah gagal.
        event.target.value = '';

        if (photos.length === 0) {
            return;
        }

        router.post(
            store.url(projectId),
            { photos },
            {
                preserveScroll: true,
                onStart: () => {
                    setMessages([]);
                    setProgress(0);
                },
                onProgress: (event) => setProgress(event?.percentage ?? 0),
                onError: (errors) =>
                    setMessages([...new Set(Object.values(errors))]),
                onHttpException: () => {
                    setMessages([
                        'Server menolak unggahan ini. Coba unggah satu per satu, atau perkecil fotonya.',
                    ]);

                    return false;
                },
                onFinish: () => setProgress(null),
            },
        );
    };

    return (
        <div className="panel-upload">
            <label htmlFor={id}>
                <b>
                    {progress === null
                        ? 'Pilih foto, atau seret ke sini'
                        : progress < 100
                          ? `Mengunggah ${Math.round(progress)}%`
                          : 'Mengecilkan foto…'}
                </b>
                <small id={`${id}-hint`}>
                    JPG, PNG, atau WebP, paling besar 15 MB per foto. Foto
                    pertama menjadi sampul.
                </small>
            </label>
            {/* Menutupi seluruh kotak, jadi menyeret file ke sini ditangani browser. */}
            <input
                id={id}
                type="file"
                multiple
                accept="image/jpeg,image/png,image/webp"
                aria-describedby={`${id}-hint`}
                disabled={progress !== null}
                onChange={upload}
            />
            {messages.length > 0 && (
                <ul role="alert" className="panel-field__error">
                    {messages.map((message) => (
                        <li key={message}>{message}</li>
                    ))}
                </ul>
            )}
        </div>
    );
}
