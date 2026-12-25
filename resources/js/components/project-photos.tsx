import { Form } from '@inertiajs/react';
import type { ChangeEvent } from 'react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { MoveButtons } from '@/components/panel/move-buttons';
import { UploadBox } from '@/components/panel/upload-box';
import { saveOrder } from '@/lib/save-order';
import { uploadTitle, useUpload } from '@/lib/use-upload';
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
    const { progress, errors, upload } = useUpload(store.url(projectId));

    const pick = (event: ChangeEvent<HTMLInputElement>) => {
        const photos = [...(event.target.files ?? [])];
        // Dikosongkan supaya file yang sama bisa dipilih lagi setelah gagal.
        event.target.value = '';

        if (photos.length > 0) {
            upload({ photos });
        }
    };

    return (
        <UploadBox
            title={uploadTitle(progress, 'Pilih foto, atau seret ke sini')}
            hint="JPG, PNG, atau WebP, paling besar 15 MB per foto. Foto pertama menjadi sampul."
            multiple
            accept="image/jpeg,image/png,image/webp"
            disabled={progress !== null}
            errors={errors}
            onChange={pick}
        />
    );
}
