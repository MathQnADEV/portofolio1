import { Form } from '@inertiajs/react';
import type { ChangeEvent, ComponentProps } from 'react';
import { ConfirmDialog } from '@/components/panel/confirm-dialog';
import { UploadBox } from '@/components/panel/upload-box';
import { uploadTitle, useUpload } from '@/lib/use-upload';
import type { StoredImage } from '@/types';

type Props = {
    /** Sebutan gambarnya di tengah kalimat, misalnya "Tokoh". */
    name: string;
    hint: string;
    accept: string;
    image: StoredImage | null;
    uploadUrl: string;
    remove: Pick<ComponentProps<typeof Form>, 'action' | 'method'>;
};

/** Satu gambar milik isi yang sudah tersimpan. Tiap tindakan langsung tersimpan. */
export function ImageSlot({
    name,
    hint,
    accept,
    image,
    uploadUrl,
    remove,
}: Props) {
    const { progress, errors, upload } = useUpload(uploadUrl);

    const pick = (event: ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0];
        // Dikosongkan supaya file yang sama bisa dipilih lagi setelah gagal.
        event.target.value = '';

        if (file) {
            upload({ image: file });
        }
    };

    return (
        <div className="panel-file is-ringkas">
            <div className="panel-file__image">
                {image ? (
                    <img
                        src={image.url}
                        alt={`Pratinjau ${name}`}
                        width={image.width ?? undefined}
                        height={image.height ?? undefined}
                    />
                ) : (
                    <p>Belum ada {name}.</p>
                )}
            </div>
            <div className="panel-form">
                <UploadBox
                    title={uploadTitle(
                        progress,
                        `${image ? 'Ganti' : 'Pilih'} ${name}`,
                    )}
                    hint={hint}
                    accept={accept}
                    disabled={progress !== null}
                    errors={errors}
                    onChange={pick}
                />
                {image && (
                    <div className="panel-actions">
                        <ConfirmDialog
                            action={`Hapus ${name}`}
                            title={`Hapus ${name}?`}
                            text="Untuk memakainya lagi, kamu harus mengunggahnya ulang."
                        >
                            <Form
                                {...remove}
                                options={{ preserveScroll: true }}
                            >
                                {({ processing }) => (
                                    <button
                                        className="panel-button is-bahaya"
                                        disabled={processing}
                                    >
                                        Hapus selamanya
                                    </button>
                                )}
                            </Form>
                        </ConfirmDialog>
                    </div>
                )}
            </div>
        </div>
    );
}
